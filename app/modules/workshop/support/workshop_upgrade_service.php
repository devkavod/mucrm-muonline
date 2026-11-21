<?php

namespace MUCRM\modules\workshop\support;

use MUCRM\modules\shop\models\shop_item;
use MUCRM\shared\services\coins\coin_wallet_service;
use MUCRM\shared\services\vault\data\shop_item_options;
use MUCRM\shared\services\vault\item_hex_service;
use MUCRM\shared\services\vault\item_presenter;
use MUCRM\shared\services\vault\vault_service;

/**
 * Calcula preço, valida e aplica upgrades no hex do baú.
 * Só permite melhorias (não rebaixa atributos).
 */
class workshop_upgrade_service
{
    /**
     * Monta o estado atual + opções disponíveis para a UI.
     *
     * @return array<string, mixed>
     */
    public static function inspect(string $accountId, string $hex): array
    {
        $hex = self::clean_hex($hex);

        if (!vault_service::account_owns_hex($accountId, $hex)) {
            throw new \Exception('Item não encontrado no seu baú.');
        }

        $described = self::describe($hex);

        if ($described === null) {
            throw new \Exception('Item não reconhecido no baú.');
        }

        if (!empty($described['details']['is_stackable'])) {
            throw new \Exception('Itens empilháveis não podem ser melhorados no Workshop.');
        }

        $details = $described['details'];
        $proto   = $described['proto'];

        self::assert_liberated($proto);

        $opts    = shop_item_options::for($proto);
        $settings = workshop_settings::all();

        $current = self::snapshot($details);
        $exeLabels = $opts['excellent'] ?? [];

        return [
            'hex'          => $hex,
            'name'         => (string) ($proto->name ?? 'Item'),
            'image'        => $proto->image ?? null,
            'image_url'    => item_image($proto->image ?? null),
            'tooltip'      => $described['tooltip'] ?? [],
            'tooltip_html' => $described['tooltip_html'] ?? '',
            'current'      => $current,
            'summary'      => self::summary_label($current),
            'options'      => [
                'max_level'       => $settings['max_level'],
                'max_excellent'   => $settings['max_excellent'],
                'excellent'       => $exeLabels,
                'can_excellent'   => (bool) ($opts['can_excellent'] ?? false),
                'can_skill'       => (bool) ($opts['can_skill'] ?? false),
                'can_socket'      => (bool) ($opts['can_socket'] ?? false),
                'max_sockets'     => (int) ($opts['max_sockets'] ?? 0),
                'socket_seeds'    => $opts['socket_seeds'] ?? [],
                'can_harmony'     => (bool) ($opts['can_harmony'] ?? false),
                'harmony_options' => $opts['harmony_options'] ?? [],
                'can_ancient'     => (bool) ($opts['can_ancient'] ?? false),
                'ancient_tiers'   => $opts['ancient_tiers'] ?? [0, 0],
                'can_380'         => (bool) ($opts['can_380'] ?? false),
                'sockets_global'  => (bool) config('webshop.sockets_enabled', false),
            ],
            'attrs'       => $settings['attrs'],
            'coin'        => $settings['coin'],
            'coin_name'   => workshop_settings::coin_name(),
        ];
    }

    /**
     * @param array<string, mixed> $desired
     * @return array{price:int, changes:array<int, array<string, mixed>>, after:array<string, mixed>, new_hex:string}
     */
    public static function quote(string $hex, array $desired): array
    {
        $hex       = self::clean_hex($hex);
        $described = self::describe($hex);

        if ($described === null) {
            throw new \Exception('Item não reconhecido no baú.');
        }

        $details  = $described['details'];
        $proto    = $described['proto'];
        $opts     = shop_item_options::for($proto);
        $current  = self::snapshot($details);
        $target   = self::normalize_target($current, $desired, $opts);
        $changes  = self::diff_changes($current, $target, $opts);
        $price    = 0;

        foreach ($changes as $change) {
            $price += (int) ($change['cost'] ?? 0);
        }

        if ($changes === []) {
            throw new \Exception('Nenhuma melhoria selecionada.');
        }

        $newHex = self::rebuild_hex($hex, $proto, $details, $target);

        return [
            'price'   => $price,
            'changes' => $changes,
            'after'   => $target,
            'summary' => self::summary_label($target),
            'new_hex' => $newHex,
        ];
    }

    /**
     * Aplica o upgrade com trava de baú + revalidação online.
     * Deve rodar dentro de \DB::transaction().
     *
     * @param array<string, mixed> $desired
     */
    public static function apply(object $account, string $hex, array $desired): array
    {
        $accountId = (string) $account->memb___id;
        $hex       = self::clean_hex($hex);
        $coin      = workshop_settings::coin_index();

        $vault = new vault_service($accountId);
        $vault->lock_warehouse();

        // Revalida DENTRO da transaction (depois do lock).
        if ($account->account_is_connected()) {
            throw new \Exception('Conta logada no jogo detectada. Deslogue e tente novamente.');
        }

        $vault->initialize($accountId);

        $copies = $vault->count_item_hex($hex);

        if ($copies < 1) {
            throw new \Exception('Item não encontrado no baú. Atualize a página e tente novamente.');
        }

        if ($copies > 1) {
            throw new \Exception('Há mais de um item idêntico no baú. Separe o item e tente de novo.');
        }

        $described = self::describe($hex);

        if ($described === null) {
            throw new \Exception('Item não reconhecido no baú.');
        }

        if (!empty($described['details']['is_stackable'])) {
            throw new \Exception('Itens empilháveis não podem ser melhorados no Workshop.');
        }

        self::assert_liberated($described['proto']);

        $quote = self::quote($hex, $desired);

        if ($quote['price'] < 0) {
            throw new \Exception('Custo inválido.');
        }

        coin_wallet_service::assert_spendable(
            $account,
            $coin,
            $quote['price'],
            coin_wallet_service::raw_balance($account, $coin)
        );

        // Debita antes de gravar o hex — se o save falhar, a transaction reverte o débito.
        if ($quote['price'] > 0) {
            coin_wallet_service::debit($account, $coin, $quote['price'], true);
        }

        if (!$vault->replace_item_hex($hex, $quote['new_hex'])) {
            throw new \Exception('Falha ao atualizar o item no baú.');
        }

        if (!$vault->save()) {
            throw new \Exception('Falha ao gravar o baú.');
        }

        // Última checagem: se logou no meio do processo, aborta e reverte tudo.
        if ($account->account_is_connected()) {
            throw new \Exception('Conta logou no jogo durante a operação. Nada foi alterado.');
        }

        return $quote;
    }

    /**
     * @return array{details:array, proto:object, tooltip:mixed, tooltip_html:string}|null
     */
    private static function describe(string $hex): ?array
    {
        $proto = self::find_proto($hex);

        if (!$proto) {
            return null;
        }

        $described = item_presenter::describe($hex, $proto, true);

        if (empty($described['details'])) {
            return null;
        }

        return [
            'details'      => $described['details'],
            'proto'        => $proto,
            'tooltip'      => $described['tooltip'] ?? [],
            'tooltip_html' => item_presenter::tooltip_html($described['details'], $proto),
        ];
    }

    private static function find_proto(string $hex): ?object
    {
        $decoded = item_presenter::decoder()->decode($hex);

        if (!$decoded) {
            return null;
        }

        return shop_item::where('section', (int) $decoded['section'])
            ->where('id_item', (int) $decoded['id_item'])
            ->first();
    }

    private static function assert_liberated(object $proto): void
    {
        if (empty($proto->active_in_workshop)) {
            throw new \Exception('Este item não está liberado para o Workshop.');
        }
    }

    /**
     * @param array<string, mixed> $details
     * @return array<string, mixed>
     */
    private static function snapshot(array $details): array
    {
        $exe = (array) ($details['exe_options'] ?? []);
        $sockets = [];

        foreach ((array) ($details['sockets'] ?? []) as $sock) {
            if (!is_array($sock)) {
                continue;
            }

            $status = (string) ($sock['status'] ?? '');

            if ($status === 'no_socket') {
                $sockets[] = shop_item_options::SOCKET_EMPTY;
            } elseif ($status === 'empty_socket') {
                $sockets[] = 254;
            } else {
                $sockets[] = (int) ($sock['seed_id'] ?? shop_item_options::SOCKET_EMPTY);
            }
        }

        while (count($sockets) < 5) {
            $sockets[] = shop_item_options::SOCKET_EMPTY;
        }

        $harmony = (array) ($details['harmony'] ?? []);

        return [
            'level'      => (int) ($details['level'] ?? 0),
            'additional' => (int) ($details['additional'] ?? 0),
            'luck'       => (bool) ($details['luck'] ?? false),
            'skill'      => (bool) ($details['skill'] ?? false),
            'excellent'  => [
                1 => (bool) ($exe['option_1'] ?? false),
                2 => (bool) ($exe['option_2'] ?? false),
                3 => (bool) ($exe['option_3'] ?? false),
                4 => (bool) ($exe['option_4'] ?? false),
                5 => (bool) ($exe['option_5'] ?? false),
                6 => (bool) ($exe['option_6'] ?? false),
            ],
            'ancient'    => (int) ($details['ancient_tier'] ?? 0),
            'harmony'    => (int) (
                (($harmony['type'] ?? 0) << 4) | (($harmony['level'] ?? 0) & 0x0F)
            ),
            'sockets'    => array_slice($sockets, 0, 5),
            'item_380'   => (bool) ($details['is_380'] ?? false),
        ];
    }

    /**
     * @param array<string, mixed> $current
     * @param array<string, mixed> $desired
     * @param array<string, mixed> $opts
     * @return array<string, mixed>
     */
    private static function normalize_target(array $current, array $desired, array $opts): array
    {
        $maxLevel = workshop_settings::max_level();
        $target   = $current;

        if (array_key_exists('level', $desired)) {
            $target['level'] = max($current['level'], min($maxLevel, (int) $desired['level']));
        }

        if (array_key_exists('additional', $desired) || array_key_exists('option', $desired)) {
            $raw = (int) ($desired['additional'] ?? $desired['option'] ?? $current['additional']);
            $raw = (int) (round($raw / 4) * 4);
            $raw = max(0, min(28, $raw));
            $target['additional'] = max($current['additional'], $raw);
        }

        if (!empty($desired['luck'])) {
            $target['luck'] = true;
        }

        if (!empty($desired['skill'])) {
            // Só itens cadastrados em config/webshop/item_skills.php
            if (empty($opts['can_skill'])) {
                throw new \Exception('Este item não possui skill no cadastro do webshop.');
            }

            $target['skill'] = true;
        }

        if (isset($desired['excellent']) && is_array($desired['excellent'])) {
            $allowedExe = (array) ($opts['excellent'] ?? []);
            $maxExe     = workshop_settings::max_excellent();

            if ($allowedExe === []) {
                throw new \Exception('Este item não possui opções excelentes no webshop.');
            }

            foreach ($desired['excellent'] as $i => $on) {
                $i = (int) $i;

                if ($i < 1 || $i > 6 || !$on) {
                    continue;
                }

                // Só libera option_N se existir em excellent_options (via shop_item_options).
                if (!array_key_exists("option_{$i}", $allowedExe)) {
                    throw new \Exception("Opção excelente {$i} não existe para este item.");
                }

                $target['excellent'][$i] = true;
            }

            $exeTotal = count(array_filter($target['excellent']));

            if ($exeTotal > $maxExe) {
                throw new \Exception("Limite de excelentes neste servidor: {$maxExe}.");
            }
        }

        if (array_key_exists('ancient', $desired)) {
            $tier = max(0, min(2, (int) $desired['ancient']));

            // ancient_items.php — item precisa estar cadastrado
            if ($tier > 0 && empty($opts['can_ancient'])) {
                throw new \Exception('Este item não permite Ancient (webshop/ancient_items).');
            }

            $tiers = (array) ($opts['ancient_tiers'] ?? [0, 0]);

            if ($tier === 1 && (int) ($tiers[0] ?? 0) <= 0) {
                throw new \Exception('Este item não possui Ancient Tier I no webshop.');
            }

            if ($tier === 2 && (int) ($tiers[1] ?? 0) <= 0) {
                throw new \Exception('Este item não possui Ancient Tier II no webshop.');
            }

            $target['ancient'] = max($current['ancient'], $tier);
        }

        if (array_key_exists('harmony', $desired)) {
            $byte = (int) $desired['harmony'];

            if ($byte > 0) {
                // harmony_options.php conforme tipo do item
                if (empty($opts['can_harmony'])) {
                    throw new \Exception('Este item não permite Harmony.');
                }

                if (!shop_item_options::is_valid_harmony_byte($byte, (int) ($opts['harmony_type'] ?? 0) ?: null)) {
                    throw new \Exception('Harmony inválido para este item (webshop/harmony_options).');
                }
            }

            $target['harmony'] = $byte > 0 ? $byte : $current['harmony'];
        }

        if (isset($desired['sockets']) && is_array($desired['sockets'])) {
            // sockets_enabled + socket_items.php + socket_options.php
            if (!(bool) config('webshop.sockets_enabled', false) || empty($opts['can_socket'])) {
                throw new \Exception('Sockets não estão disponíveis para este item (webshop/socket_items).');
            }

            $max   = (int) ($opts['max_sockets'] ?? 0);
            $socks = shop_item_options::normalize_sockets(['sockets' => $desired['sockets']]);

            for ($i = 0; $i < 5; $i++) {
                if ($i >= $max) {
                    $socks[$i] = shop_item_options::SOCKET_EMPTY;
                    continue;
                }

                $byte = (int) $socks[$i];

                if ($byte !== shop_item_options::SOCKET_EMPTY && $byte !== 254
                    && !shop_item_options::is_valid_socket_byte($byte)) {
                    throw new \Exception('Socket inválido (webshop/socket_options).');
                }
            }

            $target['sockets'] = $socks;
        }

        if (!empty($desired['item_380'])) {
            // refine380_items.php
            if (empty($opts['can_380'])) {
                throw new \Exception('Este item não permite opção 380 (webshop/refine380_items).');
            }

            $target['item_380'] = true;
        }

        return $target;
    }

    /**
     * @param array<string, mixed> $current
     * @param array<string, mixed> $target
     * @param array<string, mixed> $opts
     * @return array<int, array<string, mixed>>
     */
    private static function diff_changes(array $current, array $target, array $opts): array
    {
        $changes = [];

        if ($target['level'] > $current['level']) {
            if (!workshop_settings::attr_enabled('level')) {
                throw new \Exception('Upgrade de nível está desativado.');
            }

            $steps = $target['level'] - $current['level'];
            $cost  = $steps * workshop_settings::attr_price('level');
            $changes[] = [
                'attr'  => 'level',
                'label' => "Nível +{$current['level']} → +{$target['level']}",
                'cost'  => $cost,
            ];
        }

        if ($target['additional'] > $current['additional']) {
            if (!workshop_settings::attr_enabled('option')) {
                throw new \Exception('Upgrade de opção adicional está desativado.');
            }

            $steps = (int) (($target['additional'] - $current['additional']) / 4);
            $cost  = $steps * workshop_settings::attr_price('option');
            $changes[] = [
                'attr'  => 'option',
                'label' => "Opção +{$current['additional']} → +{$target['additional']}",
                'cost'  => $cost,
            ];
        }

        if ($target['luck'] && !$current['luck']) {
            if (!workshop_settings::attr_enabled('luck')) {
                throw new \Exception('Luck está desativado no Workshop.');
            }

            $changes[] = [
                'attr'  => 'luck',
                'label' => 'Adicionar Luck',
                'cost'  => workshop_settings::attr_price('luck'),
            ];
        }

        if ($target['skill'] && !$current['skill']) {
            if (!workshop_settings::attr_enabled('skill')) {
                throw new \Exception('Skill está desativado no Workshop.');
            }

            $changes[] = [
                'attr'  => 'skill',
                'label' => 'Adicionar Skill',
                'cost'  => workshop_settings::attr_price('skill'),
            ];
        }

        $exeAdded = 0;

        foreach ($target['excellent'] as $i => $on) {
            if ($on && empty($current['excellent'][$i])) {
                $exeAdded++;
            }
        }

        if ($exeAdded > 0) {
            if (!workshop_settings::attr_enabled('excellent')) {
                throw new \Exception('Excelentes estão desativados no Workshop.');
            }

            $changes[] = [
                'attr'  => 'excellent',
                'label' => $exeAdded === 1 ? '+1 opção excelente' : "+{$exeAdded} opções excelentes",
                'cost'  => $exeAdded * workshop_settings::attr_price('excellent'),
            ];
        }

        if ($target['ancient'] > $current['ancient']) {
            if (!workshop_settings::attr_enabled('ancient')) {
                throw new \Exception('Ancient está desativado no Workshop.');
            }

            $changes[] = [
                'attr'  => 'ancient',
                'label' => 'Ancient tier ' . $target['ancient'],
                'cost'  => workshop_settings::attr_price('ancient'),
            ];
        }

        if ((int) $target['harmony'] !== (int) $current['harmony'] && (int) $target['harmony'] > 0) {
            if (!workshop_settings::attr_enabled('harmony')) {
                throw new \Exception('Harmony está desativado no Workshop.');
            }

            $changes[] = [
                'attr'  => 'harmony',
                'label' => 'Aplicar Harmony',
                'cost'  => workshop_settings::attr_price('harmony'),
            ];
        }

        $sockChanged = 0;

        for ($i = 0; $i < 5; $i++) {
            $before = (int) ($current['sockets'][$i] ?? shop_item_options::SOCKET_EMPTY);
            $after  = (int) ($target['sockets'][$i] ?? shop_item_options::SOCKET_EMPTY);

            if ($before !== $after) {
                $sockChanged++;
            }
        }

        if ($sockChanged > 0) {
            if (!workshop_settings::attr_enabled('socket')) {
                throw new \Exception('Sockets estão desativados no Workshop.');
            }

            $changes[] = [
                'attr'  => 'socket',
                'label' => $sockChanged === 1 ? '1 socket alterado' : "{$sockChanged} sockets alterados",
                'cost'  => $sockChanged * workshop_settings::attr_price('socket'),
            ];
        }

        if ($target['item_380'] && !$current['item_380']) {
            if (!workshop_settings::attr_enabled('item_380')) {
                throw new \Exception('Opção 380 está desativada no Workshop.');
            }

            $changes[] = [
                'attr'  => 'item_380',
                'label' => 'Adicionar opção 380',
                'cost'  => workshop_settings::attr_price('item_380'),
            ];
        }

        return $changes;
    }

    /**
     * @param array<string, mixed> $details
     * @param array<string, mixed> $target
     */
    private static function rebuild_hex(string $hex, object $proto, array $details, array $target): string
    {
        $serial = substr($hex, 6, 8);
        $dur    = hexdec(substr($hex, 4, 2));

        $payload = [
            'level'      => $target['level'],
            'additional' => $target['additional'],
            'luck'       => $target['luck'] ? 1 : 0,
            'skill'      => $target['skill'] ? 1 : 0,
            'ancient_1'  => $target['ancient'] === 1 ? 1 : 0,
            'ancient_2'  => $target['ancient'] === 2 ? 1 : 0,
            'harmony'    => (int) $target['harmony'],
            'sockets'    => $target['sockets'],
            'item_380'   => $target['item_380'] ? 1 : 0,
            'serial'     => $serial,
            'durability' => $dur,
        ];

        foreach ($target['excellent'] as $i => $on) {
            $payload['excellent_' . $i] = $on ? 1 : 0;
        }

        return (new item_hex_service())->generate($proto, $payload);
    }

    /**
     * @param array<string, mixed> $snap
     */
    private static function summary_label(array $snap): string
    {
        $parts = ['+' . $snap['level']];

        if ($snap['additional'] > 0) {
            $parts[] = 'opção +' . $snap['additional'];
        }

        $exeCount = count(array_filter($snap['excellent']));

        if ($exeCount > 0) {
            $parts[] = $exeCount . ' exc.';
        }

        if ($snap['luck']) {
            $parts[] = 'Luck';
        }

        if ($snap['skill']) {
            $parts[] = 'Skill';
        }

        if ($snap['ancient'] > 0) {
            $parts[] = 'Ancient T' . $snap['ancient'];
        }

        if ((int) $snap['harmony'] > 0) {
            $parts[] = 'Harmony';
        }

        if ($snap['item_380']) {
            $parts[] = '380';
        }

        return implode(' • ', $parts);
    }

    private static function clean_hex(string $hex): string
    {
        $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $hex) ?? '');

        if (!in_array(strlen($hex), [20, 32], true)) {
            throw new \Exception('Hex de item inválido.');
        }

        return $hex;
    }
}
