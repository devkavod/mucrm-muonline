<?php

namespace MUCRM\modules\workshop\support;

/**
 * Lê/escreve as regras do Workshop em config('app.plugins.workshop').
 */
class workshop_settings
{
    public const ATTRS = [
        'level'     => 'Nível (+)',
        'option'    => 'Opção adicional',
        'luck'      => 'Luck',
        'skill'     => 'Skill',
        'excellent' => 'Opção excelente',
        'ancient'   => 'Ancient',
        'harmony'   => 'Harmony',
        'socket'    => 'Socket',
        'item_380'  => 'Opção 380',
    ];

    /** Configuração completa do workshop, com os valores padrão preenchidos. */
    public static function all(): array
    {
        $cfg = (array) config('app.plugins.workshop', []);

        $attrs = [];

        foreach (self::ATTRS as $key => $label) {
            $row = (array) ($cfg['attrs'][$key] ?? []);

            $attrs[$key] = [
                'label'   => $label,
                'enabled' => (bool) ($row['enabled'] ?? false),
                'price'   => max(0, (int) ($row['price'] ?? 0)),
            ];
        }

        return [
            'active'         => (bool) ($cfg['active'] ?? false),
            'coin'           => (int) ($cfg['coin'] ?? 0),
            'max_level'      => max(0, min(15, (int) ($cfg['max_level'] ?? 15))),
            'max_excellent'  => max(0, min(6, (int) ($cfg['max_excellent'] ?? 6))),
            'attrs'          => $attrs,
        ];
    }

    /** Se o workshop está ligado. */
    public static function is_active(): bool
    {
        return (bool) (self::all()['active'] ?? false);
    }

    /** Índice da moeda cobrada em user.coins. */
    public static function coin_index(): int
    {
        return (int) (self::all()['coin'] ?? 0);
    }

    /** Nome da moeda cobrada. */
    public static function coin_name(): string
    {
        $idx = self::coin_index();

        return (string) (config("user.coins.{$idx}.name") ?? 'Moedas');
    }

    /** Se a melhoria $key (level, luck, excellent…) está liberada. */
    public static function attr_enabled(string $key): bool
    {
        return (bool) (self::all()['attrs'][$key]['enabled'] ?? false);
    }

    /** Preço da melhoria $key. */
    public static function attr_price(string $key): int
    {
        return (int) (self::all()['attrs'][$key]['price'] ?? 0);
    }

    /** Nível máximo que o item pode alcançar (padrão 15). */
    public static function max_level(): int
    {
        return (int) (self::all()['max_level'] ?? 15);
    }

    /** Quantidade máxima de opções excellent (padrão 6). */
    public static function max_excellent(): int
    {
        return (int) (self::all()['max_excellent'] ?? 6);
    }
}
