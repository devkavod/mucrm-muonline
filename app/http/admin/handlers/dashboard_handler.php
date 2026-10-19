<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\admin\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, memb_stat, user};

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
        $totalAccounts          = user::query()->count();
        $totalCharacters        = character::query()->count();
        $playersOnline          = memb_stat::query()->where('ConnectStat', 1)->count();
        $totalAccountsVip       = user::query()->where(config('app.vip.column'), '>', 0)->count();
        $totalAccountsBlocked   = user::query()->where('bloc_code', '=', 1)->count();
        $totalCharactersBlocked = character::query()->where('CtlCode', '=', 1)->count();

        return $this->view("panels.admin.dashboard", compact('totalAccounts', 'totalCharacters', 'playersOnline', 'totalAccountsVip', 'totalAccountsBlocked', 'totalCharactersBlocked'))
            ->title('Dashboard', 'Seja bem-vindo ao painel de controle!');
    }

    public function players_online()
    {
       
        $players_online = character::get_players_online();
            
        return $this->view("panels.admin.players_online", compact('players_online'))->title('Jogadores Online');
    }
}
