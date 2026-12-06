<?php

namespace MUCRM\modules\item_editor\support;

use MUCRM\modules\account\models\{character, user};
use MUCRM\modules\item_editor\models\item_editor_log;
use MUCRM\modules\shop\models\shop_item;
use MUCRM\modules\prizes\support\player_prize_service;
use MUCRM\shared\services\vault\{item_hex_service, vault_service};
use MUCRM\shared\services\vault\data\shop_item_options;

/**
 * Regras do editor de baú: busca de contas, leitura do baú, adicionar e remover itens.
 *
 * Alterações exigem conta offline, rodam em transação e são auditadas.
 */
class item_editor_service
{
    /** Contas cujo login ou personagem contém $term (até $limit). */
    public static function search(string $term, int $limit = 20): array
    {
        $term = trim($term);
        if ($term === '') {
            return [];
        }

        $accounts = user::query()
            ->where('memb___id', 'like', '%' . $term . '%')
            ->limit($limit)
            ->get();

        $byCharacter = character::query()
            ->where('Name', 'like', '%' . $term . '%')
            ->limit($limit)
            ->get();

        $map = [];

        foreach ($accounts as $account) {
            $map[$account->memb___id] = self::account_card($account);
        }

        foreach ($byCharacter as $char) {
            $accountId = (string) $char->AccountID;
            if (!isset($map[$accountId])) {
                $account = user::query()->where('memb___id', $accountId)->first();
                if ($account) {
                    $map[$accountId] = self::account_card($account);
                }
            }
        }

        return array_values($map);
    }

    /** Baú da conta para o editor; se a conta estiver online, vem como somente leitura. */
    public static function load_vault(string $accountId): array
    {
        $account = self::require_account($accountId);
        $online  = $account->account_is_connected();

        $vault = new vault_service($accountId);
        $vault->initialize($accountId);
        $state = $vault->get_editor_state();

        $characters = character::query()
            ->where('AccountID', $accountId)
            ->select('Name', 'cLevel', 'Class')
            ->order_by('Name', 'ASC')
            ->get();

        return [
            'account'    => $accountId,
            'online'     => $online,
            'readonly'   => $online,
            'characters' => $characters,
            'vault'      => $state,
        ];
    }

    /**
     * @param array<string, mixed> $attrs
     */
    public static function add_item(
        string $accountId,
        int $protoId,
        array $attrs,
        string $admin,
        ?string $characterName = null
    ): array {
        return \DB::transaction(function () use ($accountId, $protoId, $attrs, $admin, $characterName) {
            $account = self::require_account($accountId);
            self::assert_offline($account);

            $proto = shop_item::find($protoId);
            if (!$proto) {
                throw new \RuntimeException('Item não encontrado no catálogo.');
            }

            $width  = max(1, (int) ($proto->x ?? 1));
            $height = max(1, (int) ($proto->y ?? 1));

            $details = self::build_hex_details($attrs);
            $itemData = (object) array_merge($proto->to_array(), [
                'aditional' => (int) ($details['aditional'] ?? 0),
            ], $details);

            $hex = (new item_hex_service())->generate($itemData, $details);
            self::assert_hex_length($hex);

            $vault = new vault_service($accountId);
            $vault->initialize($accountId);
            $vault->lock_warehouse();
            $vault->initialize($accountId); // reler sob lock

            self::assert_offline(self::require_account($accountId));

            if (!$vault->add_item($hex, $width, $height)) {
                throw new \RuntimeException('Não há espaço livre compatível no baú para este item.');
            }

            if (!$vault->save()) {
                throw new \RuntimeException('Falha ao gravar o baú.');
            }

            // Recheck pós-save (padrão market/workshop): se logou durante a gravação, aborta e faz rollback.
            self::assert_offline(self::require_account($accountId));

            $slot = $vault->find_slot_index_by_hex($hex);

            item_editor_audit::record(
                $accountId,
                item_editor_log::OP_ADD,
                $admin,
                $characterName,
                $slot,
                null,
                $hex,
                $proto->name
            );

            return [
                'hex'   => $hex,
                'slot'  => $slot,
                'vault' => $vault->get_editor_state(),
            ];
        });
    }

    /**
     * @param array<string, mixed> $attrs
     */
    public static function edit_item(
        string $accountId,
        string $oldHex,
        int $protoId,
        array $attrs,
        string $admin,
        ?string $characterName = null
    ): array {
        return \DB::transaction(function () use ($accountId, $oldHex, $protoId, $attrs, $admin, $characterName) {
            $account = self::require_account($accountId);
            self::assert_offline($account);

            $oldHex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $oldHex) ?? '');
            $proto  = shop_item::find($protoId);
            if (!$proto) {
                throw new \RuntimeException('Item não encontrado no catálogo.');
            }

            $details = self::build_hex_details($attrs);
            // Preserva serial do item existente.
            if (strlen($oldHex) >= 14) {
                $details['serial'] = substr($oldHex, 6, 8);
            }

            $itemData = (object) array_merge($proto->to_array(), [
                'aditional' => (int) ($details['aditional'] ?? 0),
            ], $details);

            $newHex = (new item_hex_service())->generate($itemData, $details);
            self::assert_hex_length($newHex);

            $vault = new vault_service($accountId);
            $vault->initialize($accountId);
            $vault->lock_warehouse();
            $vault->initialize($accountId);

            self::assert_offline(self::require_account($accountId));

            $slot = $vault->find_slot_index_by_hex($oldHex);
            if ($slot === null) {
                throw new \RuntimeException('Item não encontrado no baú (pode ter sido alterado).');
            }

            if (!$vault->replace_item_hex($oldHex, $newHex)) {
                throw new \RuntimeException('Não foi possível atualizar o item no baú.');
            }

            if (!$vault->save()) {
                throw new \RuntimeException('Falha ao gravar o baú.');
            }

            self::assert_offline(self::require_account($accountId));

            item_editor_audit::record(
                $accountId,
                item_editor_log::OP_EDIT,
                $admin,
                $characterName,
                $slot,
                $oldHex,
                $newHex,
                $proto->name
            );

            return [
                'hex'   => $newHex,
                'slot'  => $slot,
                'vault' => $vault->get_editor_state(),
            ];
        });
    }

    /**
     * Remove do baú o item com esse hex e registra na auditoria. Lança exceção se a conta estiver
     * online ou o item não existir.
     */
    public static function delete_item(
        string $accountId,
        string $hex,
        string $admin,
        ?string $characterName = null
    ): array {
        return \DB::transaction(function () use ($accountId, $hex, $admin, $characterName) {
            $account = self::require_account($accountId);
            self::assert_offline($account);

            $hex = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $hex) ?? '');

            $vault = new vault_service($accountId);
            $vault->initialize($accountId);
            $vault->lock_warehouse();
            $vault->initialize($accountId);

            self::assert_offline(self::require_account($accountId));

            $slot = $vault->find_slot_index_by_hex($hex);
            if ($slot === null) {
                throw new \RuntimeException('Item não encontrado no baú.');
            }

            $shopItem = $vault->find_shop_item_by_vault_hex($hex);
            $width    = max(1, (int) ($shopItem->x ?? 1));
            $height   = max(1, (int) ($shopItem->y ?? 1));
            $label    = $shopItem->name ?? 'Item desconhecido';

            if (!$vault->clear_item_hex($hex, $width, $height)) {
                throw new \RuntimeException('Não foi possível remover o item.');
            }

            if (!$vault->save()) {
                throw new \RuntimeException('Falha ao gravar o baú.');
            }

            self::assert_offline(self::require_account($accountId));

            item_editor_audit::record(
                $accountId,
                item_editor_log::OP_DELETE,
                $admin,
                $characterName,
                $slot,
                $hex,
                null,
                $label
            );

            return [
                'vault' => $vault->get_editor_state(),
            ];
        });
    }

    /**
     * @return array<int, array{id:int,label:string,image:string,x:int,y:int,section:int}>
     */
    public static function catalog_items(): array
    {
        $categories = config('webshop.categories_items', []);
        $out = [];

        foreach (shop_item::order_by('section', 'ASC')->order_by('name', 'ASC')->get() as $item) {
            $sectionName = $categories[$item->section] ?? ('Seção ' . $item->section);
            $out[] = [
                'id'      => (int) $item->id,
                'label'   => "[{$sectionName}] {$item->name} (S{$item->section} / I{$item->id_item})",
                'image'   => item_image($item->image),
                'x'       => max(1, (int) $item->x),
                'y'       => max(1, (int) $item->y),
                'section' => (int) $item->section,
            ];
        }

        return $out;
    }

    /**
     * Opções permitidas para o item da loja (nível, excellent, ancient, harmony, sockets…). Lança
     * exceção se o item não existir.
     */
    public static function proto_options(int $protoId): array
    {
        $proto = shop_item::find($protoId);
        if (!$proto) {
            throw new \RuntimeException('Item não encontrado no catálogo.');
        }

        $options = shop_item_options::for($proto);
        $socketsEnabled = (bool) config('webshop.sockets_enabled', false);

        // Alpine: lista plana de grupos (evita x-for em object associativo).
        $socketGroups = [];
        foreach (($options['socket_seeds'] ?? []) as $group => $seeds) {
            $opts = [];
            foreach ((array) $seeds as $byte => $label) {
                $opts[] = [
                    'value' => (string) $byte,
                    'label' => (string) $label,
                ];
            }
            $socketGroups[] = [
                'label'   => (string) $group,
                'options' => $opts,
            ];
        }

        $ancientOptions = [['value' => '0', 'label' => 'Nenhum']];
        $tiers = $options['ancient_tiers'] ?? [0, 0];
        if (!empty($tiers[0])) {
            $ancientOptions[] = ['value' => '1', 'label' => 'Ancient Tier 1'];
        }
        if (!empty($tiers[1])) {
            $ancientOptions[] = ['value' => '2', 'label' => 'Ancient Tier 2'];
        }

        return [
            'proto' => [
                'id'    => (int) $proto->id,
                'name'  => (string) $proto->name,
                'image' => item_image($proto->image),
                'x'     => max(1, (int) $proto->x),
                'y'     => max(1, (int) $proto->y),
            ],
            'options'           => $options,
            'harmony_options'   => array_values($options['harmony_options'] ?? []),
            'socket_groups'     => $socketGroups,
            'ancient_options'   => $ancientOptions,
            'sockets_enabled'   => $socketsEnabled,
            'db_version'        => (int) config('webshop.db_version', 2),
        ];
    }

    /** Últimas alterações feitas no baú da conta. */
    public static function recent_logs(string $accountId, int $limit = 20): array
    {
        return item_editor_log::query()
            ->where('account', $accountId)
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->get_items();
    }

    /**
     * @param array<string, mixed> $attrs
     * @return array<string, mixed>
     */
    public static function build_hex_details(array $attrs): array
    {
        // Reusa o mesmo mapeamento de prêmios/shop (excellent 0/3/5/6 → bits).
        $source = (object) [
            'item_level'       => (int) ($attrs['item_level'] ?? $attrs['level'] ?? 0),
            'item_luck'        => (int) ($attrs['item_luck'] ?? $attrs['luck'] ?? 0),
            'item_skill'       => (int) ($attrs['item_skill'] ?? $attrs['skill'] ?? 0),
            'item_aditional'   => (int) ($attrs['item_aditional'] ?? $attrs['aditional'] ?? 0),
            'item_excellent'   => (int) ($attrs['item_excellent'] ?? 0),
            'item_380_active'  => (int) ($attrs['item_380_active'] ?? $attrs['item_380'] ?? 0),
            'item_harmony_opt' => (int) ($attrs['item_harmony_opt'] ?? $attrs['harmony'] ?? 0),
            'item_ancient_opt' => (int) ($attrs['item_ancient_opt'] ?? 0),
            'socket_1'         => (int) ($attrs['socket_1'] ?? 255),
            'socket_2'         => (int) ($attrs['socket_2'] ?? 255),
            'socket_3'         => (int) ($attrs['socket_3'] ?? 255),
            'socket_4'         => (int) ($attrs['socket_4'] ?? 255),
            'socket_5'         => (int) ($attrs['socket_5'] ?? 255),
        ];

        $details = player_prize_service::build_validate($source);

        if (isset($attrs['durability']) && $attrs['durability'] !== '') {
            $details['durability'] = max(0, min(255, (int) $attrs['durability']));
        }

        if (!empty($attrs['serial'])) {
            $details['serial'] = (string) $attrs['serial'];
        }

        return $details;
    }

    private static function account_card(user $account): array
    {
        $chars = character::query()
            ->where('AccountID', $account->memb___id)
            ->select('Name', 'cLevel')
            ->order_by('Name', 'ASC')
            ->limit(10)
            ->get();

        $charList = [];
        foreach ($chars as $c) {
            $charList[] = [
                'name'  => (string) $c->Name,
                'level' => (int) $c->cLevel,
            ];
        }

        return [
            'account'    => (string) $account->memb___id,
            'online'     => $account->account_is_connected(),
            'characters' => $charList,
        ];
    }

    private static function require_account(string $accountId): user
    {
        $account = user::query()->where('memb___id', $accountId)->first();
        if (!$account) {
            throw new \RuntimeException('Conta não encontrada.');
        }

        return $account;
    }

    private static function assert_offline(user $account): void
    {
        if ($account->account_is_connected()) {
            throw new \RuntimeException('A conta está online no jogo. Desconecte antes de editar o baú.');
        }
    }

    private static function assert_hex_length(string $hex): void
    {
        $dbVersion = (int) config('webshop.db_version', 2);
        $expected  = $dbVersion > 1 ? 32 : 20;

        if (strlen($hex) !== $expected) {
            throw new \RuntimeException("Hex gerado inválido (esperado {$expected} caracteres).");
        }
    }
}
