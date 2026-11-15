<?php

/**
 * Helpers do tema Muvoke (substituem o que o Inertia entregava em shell.props / lib/list.js).
 * Carregado com require_once pelo layout e pelos componentes que precisam dele.
 */

if (!function_exists('muvoke_route')) {
    /** URL de uma rota nomeada; null se a rota não existir (módulo desligado). */
    function muvoke_route(string $name, array $params = []): ?string
    {
        try {
            return (string) to($name, $params);
        } catch (\Throwable) {
            return null;
        }
    }
}

if (!function_exists('muvoke_is')) {
    /** A rota nomeada é a página atual (ou uma página filha dela)? */
    function muvoke_is(string $name, bool $children = true): bool
    {
        try {
            $url = to($name);

            return $children && $name !== 'home' ? $url->is_route('*') : $url->is_route();
        } catch (\Throwable) {
            return false;
        }
    }
}

if (!function_exists('muvoke_flag')) {
    function muvoke_flag(string $key): bool
    {
        return (bool) config($key);
    }
}

if (!function_exists('muvoke_money')) {
    /** money() do lib/list.js: 1234567 → 1.234.567 */
    function muvoke_money(mixed $value): string
    {
        return number_format((float) ($value ?: 0), 0, ',', '.');
    }
}

if (!function_exists('muvoke_score')) {
    /** Pontuação numérica formatada; textos passam como vieram. */
    function muvoke_score(mixed $value): string
    {
        return $value !== null && $value !== '' && is_numeric($value) ? muvoke_money($value) : (string) $value;
    }
}

if (!function_exists('muvoke_when')) {
    /** when() do lib/list.js: data do banco → dd/mm/aaaa hh:mm. */
    function muvoke_when(mixed $value): string
    {
        if (is_object($value) && method_exists($value, 'format')) {
            return $value->format('d/m/Y H:i');
        }

        $text = (string) $value;

        return preg_match('/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/', $text, $m) ? "{$m[3]}/{$m[2]}/{$m[1]} {$m[4]}:{$m[5]}" : $text;
    }
}

if (!function_exists('muvoke_json')) {
    /** JSON seguro para dentro de atributos HTML (x-data="..."). */
    function muvoke_json(mixed $value): string
    {
        return e(json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}

if (!function_exists('muvoke_mark')) {
    /**
     * Marca da guild (Mark.vue). O backend gera <svg width="N" height="N"> sem viewBox;
     * o viewBox é acrescentado para a marca preencher qualquer tamanho de caixa.
     */
    function muvoke_mark(mixed $hexa, string $class = 'h-6 w-6', int $size = 64): string
    {
        if ($hexa === null || $hexa === '') {
            return '';
        }

        try {
            $svg = (string) mark((string) $hexa, $size);
        } catch (\Throwable) {
            return '';
        }

        if (!str_starts_with($svg, '<svg')) {
            return $svg !== '' ? '<img src="' . e($svg) . '" alt="" class="object-contain ' . e($class) . '" />' : '';
        }

        $head = substr($svg, 0, (int) strpos($svg, '>'));

        if (!preg_match('/viewBox=/i', $head)) {
            $width  = preg_match('/^<svg[^>]*\swidth="(\d+(?:\.\d+)?)"/i', $svg, $w) ? $w[1] : null;
            $height = preg_match('/^<svg[^>]*\sheight="(\d+(?:\.\d+)?)"/i', $svg, $h) ? $h[1] : null;

            if ($width && $height) {
                $svg = preg_replace('/^<svg/i', '<svg viewBox="0 0 ' . $width . ' ' . $height . '" preserveAspectRatio="xMidYMid meet"', $svg, 1);
            }
        }

        return '<span class="inline-flex [&_svg]:h-full [&_svg]:w-full ' . e($class) . '">' . $svg . '</span>';
    }
}

if (!function_exists('muvoke_menu')) {
    /**
     * Itens do menu principal (iguais aos do tema default), já com URL e estado ativo.
     *
     * @return list<array{label: string, route: string, href: string, on: bool}>
     */
    function muvoke_menu(): array
    {
        $items = [
            ['Home', 'home', true],
            ['Cadastrar', 'register', true],
            ['Downloads', 'download', true],
            ['Informações', 'info', true],
            ['Rankings', 'rankings', true],
            ['Mercado', 'plugins.market.item', muvoke_flag('app.plugins.market_items.active')],
            ['Shoppings', 'shoppings', muvoke_flag('app.plugins.shopping')],
            ['Roleta', 'plugins.roulette', muvoke_flag('app.plugins.roulette.active')],
            ['Pacotes', 'plugins.packages', muvoke_flag('app.plugins.packages')],
            ['Pacotes Promocionais', 'guardian.packages.index', muvoke_flag('app.plugins.shop_guardian')],
            ['Mercado de Personagens', 'plugins.market.character', muvoke_flag('app.plugins.market_character.active')],
            ['Doações VIP', 'donation', true],
        ];

        $menu = [];

        foreach ($items as [$label, $route, $when]) {
            if (!$when || ($href = muvoke_route($route)) === null) {
                continue;
            }

            $menu[] = ['label' => $label, 'route' => $route, 'href' => $href, 'on' => muvoke_is($route)];
        }

        return $menu;
    }
}

if (!function_exists('muvoke_account')) {
    /**
     * Dados da conta logada (antes shell.props.account): nome, plano, expiração, moedas e links.
     *
     * @return array<string, mixed>|null
     */
    function muvoke_account(): ?array
    {
        static $cache = false;

        if ($cache !== false) {
            return $cache;
        }

        if (!logged()) {
            return $cache = null;
        }

        try {
            $user = account();

            if (!is_object($user)) {
                return $cache = null;
            }

            $plan = '';

            try {
                $types = (array) config('app.vip.types', []);
                $plan  = (string) ($types[$user->account_plan()] ?? '');
            } catch (\Throwable) {
            }

            $expires = '';

            try {
                $expire  = $user->AccountExpireDate ?? null;
                $expires = is_object($expire) && method_exists($expire, 'to_date_br') ? $expire->to_date_br() : (is_string($expire) ? $expire : '');
            } catch (\Throwable) {
            }

            $coins = [];

            try {
                foreach ((array) $user->get_coins() as $coin) {
                    if (is_array($coin)) {
                        $coins[] = ['name' => (string) ($coin['name'] ?? ''), 'value' => $coin['value'] ?? 0];
                    }
                }
            } catch (\Throwable) {
            }

            $links = [];

            foreach ([
                ['Minha Conta', 'user.panel', true],
                ['Troca de Moedas', 'plugins.coin.index', muvoke_flag('user.exchange.active')],
                ['Vender Personagem', 'plugins.market.character.index', muvoke_flag('app.plugins.market_character.active')],
                ['Mercado de Itens', 'plugins.market.item.index', muvoke_flag('app.plugins.market_items.active')],
                ['Reciclar Itens', 'plugins.recycle.index', muvoke_flag('app.plugins.recycle.active')],
                ['Leilões', 'plugins.auction', muvoke_flag('app.plugins.auction.active')],
                ['Meus Prêmios', 'plugins.prizes', true],
                ['Sair da Conta', 'user.logout', true],
            ] as [$label, $route, $when]) {
                if ($when && ($href = muvoke_route($route)) !== null) {
                    $links[] = ['label' => $label, 'route' => $route, 'href' => $href, 'leave' => $route === 'user.logout'];
                }
            }

            return $cache = [
                'name'    => (string) ($user->memb_name ?? ''),
                'plan'    => $plan,
                'expires' => $expires,
                'coins'   => $coins,
                'links'   => $links,
                'options' => [
                    'email'    => (bool) config('user.alter_email', true),
                    'password' => (bool) config('user.alter_password', true),
                    'pid'      => (bool) config('user.alter_personalid', true),
                ],
            ];
        } catch (\Throwable) {
            return $cache = null;
        }
    }
}

if (!function_exists('muvoke_server')) {
    /** Dados do servidor (antes shell.props.server). */
    function muvoke_server(): array
    {
        return [
            'name'       => (string) config('app.server.name', 'MUCRM'),
            'version'    => (string) config('app.server.version', ''),
            'experience' => (string) config('app.server.experience', ''),
            'drop'       => (string) config('app.server.bug_bless', ''),
            'max_level'  => (string) config('app.server.max_level', ''),
            'max_points' => number_format((float) config('app.server.max_points', 0), 0, ',', '.'),
            'type_reset' => trim((string) config('app.server.type_reset', '')),
        ];
    }
}

if (!function_exists('muvoke_online')) {
    /** @return list<array{name: string, total: int}> */
    function muvoke_online(): array
    {
        if (!function_exists('get_accounts_online')) {
            return [];
        }

        try {
            $rows = [];

            foreach (get_accounts_online() as $server => $total) {
                $rows[] = ['name' => (string) $server, 'total' => (int) $total];
            }

            return $rows;
        } catch (\Throwable) {
            return [];
        }
    }
}

if (!function_exists('muvoke_events')) {
    /** Eventos automáticos de config/events.php normalizados para o Alpine. */
    function muvoke_events(string $type): array
    {
        $events = [];

        foreach ((array) config('events.' . $type, []) as $event) {
            if (!is_array($event)) {
                continue;
            }

            $times = [];

            foreach ((array) ($event['times'] ?? []) as $time) {
                if (is_string($time) && str_contains($time, ':')) {
                    $times[] = $time;
                }
            }

            $events[] = [
                'name'   => (string) ($event['name'] ?? ''),
                'times'  => $times,
                'days'   => array_values(array_map('intval', (array) ($event['days'] ?? []))),
                'active' => ($event['active'] ?? true) !== false,
            ];
        }

        return $events;
    }
}

if (!function_exists('muvoke_rows')) {
    /** Qualquer coleção / lista / generator → array simples (rows() do lib/list.js). */
    function muvoke_rows(mixed $value): array
    {
        if (!$value) {
            return [];
        }

        if (is_array($value)) {
            return array_values($value);
        }

        if (is_object($value) && method_exists($value, 'get_items')) {
            return array_values((array) $value->get_items());
        }

        if (is_iterable($value)) {
            return array_values(iterator_to_array($value, false));
        }

        return [];
    }
}

if (!function_exists('muvoke_fenrir_tone')) {
    function muvoke_fenrir_tone(string $type): string
    {
        return match ($type) {
            'golden' => 'text-yellow-400',
            'black'  => 'text-zinc-300',
            'blue'   => 'text-sky-400',
            default  => 'text-red-400',
        };
    }
}

if (!function_exists('muvoke_boards')) {
    /**
     * Quadros de ranking da home (rank.js → boardsOf).
     * Estilos table/compact devolvem grupos [{title, rankings}]; o estilo box devolve {rankings} com o 1º de cada categoria.
     *
     * @return list<array{title: string, list: array}>
     */
    function muvoke_boards(mixed $payload): array
    {
        if (!is_array($payload)) {
            return [];
        }

        if (isset($payload['rankings']) && is_array($payload['rankings'])) {
            return array_map(static fn($rank) => ['title' => (string) ($rank['title'] ?? 'Ranking'), 'list' => [$rank]], array_values($payload['rankings']));
        }

        $boards = [];

        foreach ($payload as $group) {
            if (is_array($group) && isset($group['rankings'])) {
                $boards[] = ['title' => (string) ($group['title'] ?? 'Ranking'), 'list' => muvoke_rows($group['rankings'])];
            }
        }

        return $boards;
    }
}

if (!function_exists('muvoke_custom_events')) {
    /**
     * Campeões de config/events_custom.php (HomeEventRankings.vue).
     * Com 'characters' o evento é de time (Dupla/Trio): members [{name, level, avatar}].
     * Sem 'characters' é de guild (Battle Guild): guild {name, master, mark}.
     *
     * @return list<array<string, mixed>>
     */
    function muvoke_custom_events(): array
    {
        $out = [];

        foreach ((array) config('events_custom', []) as $key => $event) {
            if (!is_array($event) || ($event['active'] ?? true) === false) {
                continue;
            }

            $team = array_key_exists('characters', $event);
            $item = [
                'key'     => (string) $key,
                'title'   => (string) ($event['title'] ?? ''),
                'mode'    => (string) ($event['mode'] ?? ''),
                'type'    => $team ? 'team' : 'guild',
                'size'    => (int) ($event['size'] ?? 0),
                'members' => [],
                'guild'   => null,
            ];

            if ($team) {
                foreach ((array) $event['characters'] as $name) {
                    $name = trim((string) $name);

                    if ($name !== '') {
                        $item['members'][] = muvoke_champion_character($name);
                    }
                }
            } else {
                $name = trim((string) ($event['guild'] ?? ''));

                if ($name !== '') {
                    $item['guild'] = muvoke_champion_guild($name);
                }
            }

            $out[] = $item;
        }

        return $out;
    }
}

if (!function_exists('muvoke_champion_character')) {
    /** @return array{name: string, level: int, avatar: string} */
    function muvoke_champion_character(string $name): array
    {
        $found = \MUCRM\shared\services\platform_cache::remember('home_rankings', 'muvoke_champion_char_' . md5($name), static function () use ($name): array {
            try {
                $row = \MUCRM\modules\account\models\character::query()
                    ->select('Name, cLevel, Avatar')
                    ->where('Name', $name)
                    ->first();

                return $row ? ['name' => (string) $row->Name, 'level' => (int) $row->cLevel, 'avatar' => $row->Avatar] : [];
            } catch (\Throwable) {
                return [];
            }
        });

        return [
            'name'   => (string) ($found['name'] ?? $name),
            'level'  => (int) ($found['level'] ?? 0),
            'avatar' => !empty($found) ? (string) avatar($found['avatar'] ?? null) : '',
        ];
    }
}

if (!function_exists('muvoke_champion_guild')) {
    /** @return array{name: string, master: string, mark: ?string} */
    function muvoke_champion_guild(string $name): array
    {
        $found = \MUCRM\shared\services\platform_cache::remember('home_rankings', 'muvoke_champion_guild_' . md5($name), static function () use ($name): array {
            try {
                $row = \MUCRM\modules\account\models\guild::query()
                    ->select('G_Name, G_Master, G_Mark')
                    ->where('G_Name', $name)
                    ->first();

                return $row ? ['name' => (string) $row->G_Name, 'master' => (string) $row->G_Master, 'mark' => $row->G_Mark] : [];
            } catch (\Throwable) {
                return [];
            }
        });

        return [
            'name'   => (string) ($found['name'] ?? $name),
            'master' => (string) ($found['master'] ?? ''),
            'mark'   => $found['mark'] ?? null,
        ];
    }
}

if (!function_exists('muvoke_class_name')) {
    function muvoke_class_name(mixed $id): string
    {
        $classes = (array) config('character.classes', []);

        return (string) ($classes[$id]['name'] ?? '');
    }
}

if (!function_exists('muvoke_vault_cells')) {
    /**
     * Itens do baú com posição (Vault.js vaultCells, sem células vazias).
     * Cada célula: ['line'=>int, 'col'=>int, 'x'=>int, 'y'=>int, 'item'=>array].
     * Itens que ocupam mais de uma casa não geram células nas casas cobertas.
     */
    function muvoke_vault_cells(mixed $items): array
    {
        $cells = [];

        foreach ((array) $items as $line => $columns) {
            foreach ((array) $columns as $column => $item) {
                if (!is_array($item)) {
                    continue;
                }

                $cells[] = [
                    'line' => (int) $line,
                    'col'  => (int) $column,
                    'x'    => max(1, (int) ($item['x'] ?? 1)),
                    'y'    => max(1, (int) ($item['y'] ?? 1)),
                    'item' => $item,
                ];
            }
        }

        return $cells;
    }
}
