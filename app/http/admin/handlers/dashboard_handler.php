<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\http\handler;
use MUCRM\http\web\handlers\home_handler;
use MUCRM\modules\account\models\{character, memb_stat, user};
use MUCRM\shared\services\platform_cache;

/**
 * Página inicial do painel admin (/admin) e lista de jogadores online.
 */
class dashboard_handler extends handler
{
    protected string $layout = "panels.admin._layouts.app";

    /**
     * Exibe o painel de controle (Dashboard) com estatísticas gerais.
     *
     * @return mixed
     */
    public function __invoke()
    {
        $stats = platform_cache::remember('admin_dashboard', 'counts', function () {
            return [
                'totalAccounts'          => user::query()->count(),
                'totalCharacters'        => character::query()->count(),
                'playersOnline'          => memb_stat::query()->where('ConnectStat', 1)->count(),
                'totalAccountsVip'       => user::query()->where(config('app.vip.column'), '>', 0)->count(),
                'totalAccountsBlocked'   => user::query()->where('bloc_code', '=', 1)->count(),
                'totalCharactersBlocked' => character::query()->where('CtlCode', '=', 1)->count(),
            ];
        });

        extract($stats);

        return $this->view("panels.admin.dashboard", compact('totalAccounts', 'totalCharacters', 'playersOnline', 'totalAccountsVip', 'totalAccountsBlocked', 'totalCharactersBlocked'))
            ->title('Dashboard', 'Seja bem-vindo ao painel de controle!');
    }

    /** GET /admin/player-online: jogadores online agora (mesmo cache da página pública). */
    public function players_online()
    {
        $players_online = home_handler::cached_players_online();

        return $this->view("panels.admin.players_online", compact('players_online'))->title('Jogadores Online');
    }
}
