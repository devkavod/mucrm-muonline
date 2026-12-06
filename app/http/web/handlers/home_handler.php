<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character};
use MUCRM\modules\donate\models\donation;
use MUCRM\modules\post\models\post;
use MUCRM\shared\services\platform_cache;

/**
 * Página inicial (/): rankings, top doadores, top por classe, FAQ e jogadores online.
 *
 * Top por classe só aparece com app.top_class.active ligado.
 */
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
        $top_class = $this->get_top_class();
        $faq       = $this->get_faq();

        return $this->view("home", compact('top_class', 'faq'))->title('Início');
    }

    /** Slug da categoria de posts que vira o "Perguntas Frequentes" da home. */
    private const FAQ_CATEGORY = 'importante';

    /**
     * Posts ativos da categoria "Importante" (pergunta = título, resposta = conteúdo), do mais antigo ao mais novo.
     *
     * @return array<int, post>
     */
    private function get_faq(): array
    {
        try {
            $posts = post::query()
                ->where('active', true)
                ->where_has('category', function ($query) {
                    $query->where('slug', self::FAQ_CATEGORY);
                })
                ->order_by('created_at', 'asc')
                ->get();

            return $posts ? (method_exists($posts, 'get_items') ? $posts->get_items() : (array) $posts) : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Top doadores do mês atual: soma das doações aprovadas por conta, do maior para o menor.
     * Mostra o nome cadastrado da conta (memb_name), nunca o login; sem nome, o login vai mascarado.
     *
     * @return list<array{name: string, total: int}>
     */
    public static function top_donors(int $limit = 5): array
    {
        $month = date('Y-m');

        return platform_cache::remember('home_rankings', 'top_donors_' . $month . '_' . $limit, static function () use ($limit): array {
            try {
                $donors = donation::with(['user' => function ($query) {
                    $query->select(['memb___id', 'memb_name']);
                }])
                    ->where('status', 'approved')
                    ->where('account', '!=', '')
                    ->where_date('created_at', '>=', date('Y-m-01'))
                    ->where_date('created_at', '<=', date('Y-m-t'))
                    ->select_raw('account, SUM(price) as total')
                    ->group_by_raw('account')
                    ->order_by_raw('SUM(price)', 'DESC')
                    ->limit($limit)
                    ->get()
                    ->map(static function ($donation): array {
                        $account = (string) $donation->account;
                        $user    = $donation->user;
                        $name    = $user ? trim((string) $user->memb_name) : '';

                        return [
                            'name'  => $name !== '' ? $name : mb_substr($account, 0, 2) . str_repeat('*', max(1, mb_strlen($account) - 3)) . mb_substr($account, -1),
                            'total' => (int) $donation->total,
                        ];
                    });

                return $donors->get_items();
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    /** GET /players-online: lista de jogadores online (em cache). */
    public function players_online()
    {
        $players_online = self::cached_players_online();

        return $this->view("players_online", compact('players_online'))->title('Jogadores Online');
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

        return collect($cached)->map(fn ($row) => $row ? (object) $row : null);
    }
}
