<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character};
use MUCRM\shared\services\platform_cache;

class home_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe a página inicial (Home) do site.
     *
     * @return mixed
     */
    public function index()
    {
        $this->title('Início');

        $market = config('app.plugins.market_items.active') ? plug('market::home@items') : [];
        $items  = is_array($market) ? ($market['items'] ?? null) : null;
        $coin   = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';

        if (is_iterable($items)) {
            foreach ($items as $item) {
                $this->hide($item, ['item_hex', 'username']);
            }
        }

        $castle = config('app.castle_siege.active') ? plug('castle_siege::home@index') : null;

        if (is_object($castle)) {
            $castle->mark   = function_exists('mark') ? mark((string) ($castle->G_Mark ?? ''), 64) : '';
            $castle->avatar = function_exists('avatar') ? avatar($castle->Avatar ?? null) : ($castle->Avatar ?? null);
            unset($castle->G_Mark);
        }

        return $this->inertia('Home', [
            'posts'             => plug('post::web@index'),
            'sliders'           => plug('slider::slider@sliders'),
            'modals'            => plug('slider::slider@modals'),
            'modal_size'        => [
                'width'  => (int) config('system.images.modal.width', 800),
                'height' => (int) config('system.images.modal.height', 800),
            ],
            'rankings'          => $this->present_rankings(config('rankings.home_stats.enable') ? plug('hall_fame::home@rankings') : []),
            'rankings_style'    => (string) config('rankings.home_stats.style', 'box'),
            'rankings_limit'    => (int) config('rankings.home_stats.limit', 5),
            'event_rankings'    => $this->present_rankings(config('rankings.home_stats_events.enable') ? plug('hall_fame::home@rankings_events') : []),
            'event_style'       => (string) config('rankings.home_stats_events.style', 'table'),
            'event_limit'       => (int) config('rankings.home_stats_events.limit', 5),
            'show_rankings'     => (bool) config('rankings.home_stats.enable'),
            'show_events'       => (bool) config('rankings.home_stats_events.enable'),
            'market_items'      => $items,
            'market_coin'       => $coin,
            'item_sections'     => config('webshop.categories_items') ?: [],
            'fenrir_labels'     => config('webshop.fenrir.labels') ?: [],
            'castle'            => $castle,
            'castle_next'       => (string) config('app.castle_siege.next_battle', ''),
            'show_castle'       => (bool) config('app.castle_siege.active'),
            'top_class'         => $this->get_top_class(),
            'show_top_class'    => (bool) config('app.top_class.active'),
            'classes'           => config('character.classes'),
            'top_class_images'  => [
                'background' => src('images/top_class/background.jpg'),
                'arts'       => array_map(static fn ($index) => src("images/top_class/{$index}.png"), range(0, 4)),
                'icons'      => array_map(static fn ($index) => src("images/top_class/{$index}-icon.png"), range(0, 4)),
            ],
        ]);
    }

    public function players_online()
    {
        $players_online = self::cached_players_online();

        $players = [];

        foreach ($players_online as $player) {
            $row = clone $player;
            unset($row->ip, $row->hwid);

            if (!empty($row->mark) && is_string($row->mark) && function_exists('mark')) {
                $row->mark = mark($row->mark, 16);
            }

            $players[] = $row;
        }

        $this->title('Jogadores Online');

        return $this->inertia('Players', [
            'players_online' => $players,
            'classes'        => config('character.classes'),
            'maps'           => config('map'),
            'vip'            => config('app.vip.types'),
        ]);
    }

    /**
     * Lista online em array de objetos (cacheável; views usam $player->name).
     */
    public static function cached_players_online(): array
    {
        return platform_cache::remember('players_online', 'list', function () {
            $rows = [];

            foreach (character::get_players_online() as $player) {
                $rows[] = (object) [
                    'name'       => $player->name ?? null,
                    'servername' => $player->servername ?? null,
                    'ip'         => $player->ip ?? null,
                    'hwid'       => $player->hwid ?? null,
                    'vip'        => $player->vip ?? 0,
                    'level'      => $player->level ?? 0,
                    'class'      => $player->class ?? null,
                    'mapnumber'  => $player->mapnumber ?? null,
                    'mapx'       => $player->mapx ?? null,
                    'mapy'       => $player->mapy ?? null,
                    'guild'      => $player->guild ?? null,
                    'mark'       => $player->mark ?? null,
                ];
            }

            return $rows;
        });
    }

    private function get_top_class()
    {
        if (!config('app.top_class.active')) {
            return null;
        }

        $classes = [
            'sm' => [0, 1],
            'bk' => [16, 17],
            'fe' => [32, 33],
            'mg' => [48],
            'dl' => [64, 65],
        ];

        $column_resets = config('user.character.columns_profile.resets');

        $cached = platform_cache::remember('top_class', 'home', function () use ($classes, $column_resets) {
            $out = [];

            foreach ($classes as $key => $classIds) {
                $row = character::query()
                    ->select('Name, Avatar,Class,' . $column_resets . ' as resets')
                    ->where_in('Class', $classIds)
                    ->order_by($column_resets, 'desc')
                    ->first();

                $out[$key] = $row ? [
                    'Name'   => $row->Name,
                    'Avatar' => $row->Avatar,
                    'Class'  => $row->Class,
                    'resets' => $row->resets,
                ] : null;
            }

            return $out;
        });

        return array_map(static fn ($row) => $row ? (object) $row : null, array_values($cached));
    }

    private function present_rankings(mixed $payload): mixed
    {
        if (!is_array($payload)) {
            return [];
        }

        if (isset($payload['rankings']) && is_array($payload['rankings']) && !isset($payload[0])) {
            $payload['rankings'] = array_map(fn ($row) => $this->present_rank($row), $payload['rankings']);

            return $payload;
        }

        return array_map(function ($group) {
            if (!is_array($group) || !isset($group['rankings']) || !is_array($group['rankings'])) {
                return $group;
            }

            $group['rankings'] = array_map(fn ($row) => $this->present_rank($row), $group['rankings']);

            return $group;
        }, $payload);
    }

    private function present_rank(mixed $row): mixed
    {
        if (!is_array($row) || !isset($row['gmark']) || !is_string($row['gmark']) || $row['gmark'] === '') {
            return $row;
        }

        $row['mark'] = function_exists('mark') ? mark($row['gmark'], 64) : '';
        unset($row['gmark']);

        return $row;
    }

    private function hide(object $model, array $keys): void
    {
        try {
            $property = new \ReflectionProperty($model, 'hidden');
            $property->setAccessible(true);
            $current = (array) $property->getValue($model);
            $property->setValue($model, array_values(array_unique([...$current, ...$keys])));
        } catch (\Throwable) {
        }
    }
}
