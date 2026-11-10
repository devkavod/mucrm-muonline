<?php

namespace MUCRM\shared\services\vault;

use MUCRM\engine\support\config\config;
use MUCRM\shared\services\vault\data\shop_item_options;
use MUCRM\shared\services\vault\support\item_identity;

class item_hex_service
{
    private array $details = [];

    private object $itemInfo;

    private int $excelents = 0;

    private int $levelValue = 0;

    private int $ancient = 0;

    public function generate(object $itemInfo, array $details): string
    {
        $this->itemInfo   = $itemInfo;
        $this->details    = $details;
        $this->excelents  = 0;
        $this->levelValue = 0;
        $this->ancient    = 0;

        if (item_identity::is_fenrir((int) ($itemInfo->section ?? 0), (int) ($itemInfo->id_item ?? 0))) {
            $this->applyFenrirRules();
        }

        $dbVersion = (int) config::get('webshop.db_version', 2);

        $calc = $this->calculateItemIdentifiers($dbVersion);
        $item = $calc['id'];

        $this->levelValue = ((int) ($this->details['level'] ?? 0)) * 8;

        $this->applyOptionRules();

        if ($this->isEnabled('luck')) {
            $this->levelValue += 4;
        }

        if ($this->isEnabled('skill')) {
            $this->levelValue += 128;
        }

        $this->applyExcellentRules($item, $dbVersion);
        $this->applyAncientRules();

        if ($item >= 256 && (int) $this->itemInfo->section > 13) {
            $this->excelents = 128;
        }

        if ($item >= 256 && (int) $this->itemInfo->section <= 12) {
            $this->excelents = 255;
        }

        $serial = str_pad(
            dechex((int) substr((string) rand(0, 9999999999), 0, 8)),
            8,
            '0',
            STR_PAD_LEFT
        );

        // Seasons sem socket: grava FF (slot inexistente). Nunca 00 — o decoder
        // trata 0x00 como seed Fire #0 e o tooltip mostrava 5x "[Fire] Add Damage…".
        $socketsEnabled = (bool) config::get('webshop.sockets_enabled', false);
        $sockets        = $socketsEnabled
            ? shop_item_options::normalize_sockets($this->details)
            : array_fill(0, 5, shop_item_options::SOCKET_EMPTY);

        $harmony = shop_item_options::normalize_harmony(
            (int) ($this->details['harmony'] ?? $this->details['harmony_opt'] ?? 0)
        );

        $hexItem    = str_pad(dechex($item % 256), 2, '0', STR_PAD_LEFT);
        $levelItem  = str_pad(dechex($this->levelValue), 2, '0', STR_PAD_LEFT);
        // Joia empilha no byte de dura: grava a quantidade (padrão 1). Equipamento = 255.
        $durability = str_pad(dechex($this->resolve_durability_byte()), 2, '0', STR_PAD_LEFT);
        $excelents  = str_pad(dechex($this->excelents), 2, '0', STR_PAD_LEFT);
        $ancient    = str_pad(dechex($this->ancient), 2, '0', STR_PAD_LEFT);
        $category   = dechex((int) $this->itemInfo->section);
        $item380    = $this->isEnabled('item_380') ? 8 : 0;
        $harmonyHex = str_pad(dechex($harmony), 2, '0', STR_PAD_LEFT);

        $socket1 = str_pad(dechex($sockets[0]), 2, '0', STR_PAD_LEFT);
        $socket2 = str_pad(dechex($sockets[1]), 2, '0', STR_PAD_LEFT);
        $socket3 = str_pad(dechex($sockets[2]), 2, '0', STR_PAD_LEFT);
        $socket4 = str_pad(dechex($sockets[3]), 2, '0', STR_PAD_LEFT);
        $socket5 = str_pad(dechex($sockets[4]), 2, '0', STR_PAD_LEFT);

        $hexa = ($dbVersion >= 2)
            ? strtoupper(
                $hexItem .
                $levelItem .
                $durability .
                $serial .
                $excelents .
                $ancient .
                $category .
                $item380 .
                $harmonyHex .
                $socket1 .
                $socket2 .
                $socket3 .
                $socket4 .
                $socket5
            )
            : strtoupper(
                $hexItem .
                $levelItem .
                $durability .
                $serial .
                $excelents .
                $ancient .
                '00'
            );

        return $hexa;
    }

    private function calculateItemIdentifiers(int $dbVersion): array
    {
        if ($dbVersion === 1) {
            $itemConvert = (int) $this->itemInfo->id_item + ((int) $this->itemInfo->section * 32);
            $item        = (int) ($itemConvert % 256);
            $group       = (int) ($itemConvert / 256);

            if ($group === 1) {
                $this->excelents += 128;
            }

            return ['id' => $item, 'group' => $group];
        }

        return [
            'id'    => (int) $this->itemInfo->id_item,
            'group' => 0,
        ];
    }

    /**
     * Fenrir só tem a variante: nada de level, luck, adicional, ancient, harmony, 380 ou
     * socket, venha o que vier de quem chamou (combo e roleta repassam as opções do pacote
     * inteiro). A skill Tempestade de plasma é fixa, como no mix do Fenrir no jogo.
     *
     * A variante vem de `fenrir_type` ou, para quem só conhece bits, de excellent_1/2/3.
     */
    private function applyFenrirRules(): void
    {
        $type = (string) ($this->details['fenrir_type'] ?? '');

        if (!in_array($type, item_identity::FENRIR_TYPES, true)) {
            $type = item_identity::fenrir_type(
                ($this->isEnabled('excellent_1') ? 1 : 0)
                | ($this->isEnabled('excellent_2') ? 2 : 0)
                | ($this->isEnabled('excellent_3') ? 4 : 0)
            );
        }

        $bits = item_identity::fenrirBits($type);

        $this->details = [
            'skill'       => 1,
            'excellent_1' => ($bits & 1) ? 1 : 0,
            'excellent_2' => ($bits & 2) ? 1 : 0,
            'excellent_3' => ($bits & 4) ? 1 : 0,
        ];

        $this->itemInfo            = clone $this->itemInfo;
        $this->itemInfo->aditional = 0;
    }

    private function applyOptionRules(): void
    {
        $option = (int) ($this->itemInfo->aditional ?? 0);

        if ($option === 4 || $option === 20) {
            $this->levelValue += 1;
        }

        if ($option === 8 || $option === 24) {
            $this->levelValue += 2;
        }

        if ($option === 12 || $option === 28) {
            $this->levelValue += 3;
        }

        if ($option >= 16) {
            $this->excelents += 64;
        }
    }

    private function applyExcellentRules(int $item, int $dbVersion): void
    {
        if ($this->isEnabled('excellent_1')) {
            $this->excelents += 1;
        }

        if ($this->isEnabled('excellent_2')) {
            $this->excelents += 2;
        }

        if ($this->isEnabled('excellent_3')) {
            $this->excelents += 4;
        }

        if ($this->isEnabled('excellent_4')) {
            $this->excelents += 8;
        }

        if ((int) $this->itemInfo->section === 12 && $dbVersion >= 2) {
            if (in_array($item, [0, 1, 2, 3, 4, 5, 6], true)) {
                if ($this->isEnabled('excellent_5')) {
                    $this->excelents += 16;
                }

                if ($this->isEnabled('excellent_6')) {
                    $this->excelents += 32;
                }
            }
        } else {
            if ($this->isEnabled('excellent_5')) {
                $this->excelents += 16;
            }

            if ($this->isEnabled('excellent_6')) {
                $this->excelents += 32;
            }
        }
    }

    private function applyAncientRules(): void
    {
        $ancient1 = (int) ($this->details['ancient_1'] ?? 0);
        $ancient2 = (int) ($this->details['ancient_2'] ?? 0);

        if ($ancient2 == 1) {
            $this->ancient = 10;
        } elseif ($ancient1 == 1) {
            $this->ancient = 5;
        } else {
            $this->ancient = 0;
        }
    }

    private function isEnabled(string $key): bool
    {
        return isset($this->details[$key]) && (int) $this->details[$key] === 1;
    }

    /**
     * Joia: byte de dura = quantidade do stack (1–255).
     * Demais itens: 255 (durabilidade cheia padrão da loja).
     */
    private function resolve_durability_byte(): int
    {
        $section = (int) ($this->itemInfo->section ?? 0);
        $index   = (int) ($this->itemInfo->id_item ?? 0);
        $name    = isset($this->itemInfo->name) ? (string) $this->itemInfo->name : null;

        if (!item_identity::isJewel($section, $index, $name)
            && !item_identity::isBundle($section, $index, $name)) {
            return 255;
        }

        if (item_identity::isBundle($section, $index, $name)) {
            // Bundle usa level para quantidade; dura fica neutra.
            return 1;
        }

        $qty = (int) ($this->details['quantity'] ?? $this->details['durability'] ?? 1);

        return max(1, min(255, $qty));
    }
}
