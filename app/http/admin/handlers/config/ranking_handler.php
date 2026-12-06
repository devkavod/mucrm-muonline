<?php

namespace MUCRM\http\admin\handlers\config;

use MUCRM\engine\support\config\config_write;
use MUCRM\engine\support\{request, responder, str};
use MUCRM\http\handler;
use MUCRM\shared\services\platform_cache;

/**
 * Rankings no painel admin (/admin/config/rankings).
 *
 * Três grupos, cada um com ligado, limite, estilo e lista (título, tabela, coluna, tag):
 * - home: rankings.home_stats;
 * - home_events: rankings.home_stats_events;
 * - geral: rankings.geral_stats (página /rankings; o slug é gerado pelo título).
 */
class ranking_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /** GET /admin/config/rankings: tela de rankings. */
    public function __invoke(request $req, responder $res)
    {
        return $this->view("panels.admin.configs.rankings")->title('Configurações de Ranking');
    }

    /**
     * POST /admin/config/ranking/update/{scope}: grava o grupo {scope} (home, home_events ou geral)
     * e limpa o cache dos rankings.
     */
    public function update(request $req, responder $res)
    {
        $scope = $req->route('scope', 'home');

        $req->check([
            'enable'   => 'required',
            'limit'    => 'required|numeric',
            'style'    => 'required|string',
            'rankings' => 'nullable|array',
        ]);

        $prefix = match($scope) {
            'home'        => 'rankings.home_stats',
            'home_events' => 'rankings.home_stats_events',
            default       => 'rankings.geral_stats'
        };

        $rankings = $req->input('rankings', []);

        $sanitizedRankings = [];

        foreach ($rankings as $rank) {
            if (empty($rank['title'])) {
                continue;
            }

            $item = [
                'title'  => trim($rank['title']),
                'table'  => trim($rank['table'] ?? 'Character'),
                'column' => trim($rank['column'] ?? 'Resets'),
                'tag'    => trim($rank['tag'] ?? 'RR'),
            ];

            // Inclui o slug apenas no escopo geral_stats se necessário
            if ($scope === 'geral') {
                $item['slug'] = str::slugfy($rank['title']);
            }

            $sanitizedRankings[] = $item;
        }

        config_write::set_many([
            "{$prefix}.enable"   => ($req->input('enable') === '1'),
            "{$prefix}.limit"    => (int) $req->input('limit'),
            "{$prefix}.style"    => $req->input('style'),
            "{$prefix}.rankings" => $sanitizedRankings,
        ]);

        platform_cache::flush_rankings();

        return $res->success('Configurações de ranking salvas!')->back('admin.config.ranking');
    }
}
