<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */
namespace MUCRM\http\admin\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\{character, memb_stat, user};
class dashboard_handler extends handler
{
    protected string $layout = "panels.admin.layouts.app";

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

    /**
     * Limpa o cache de views e de framework do ecossistema.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function clearCache(request $req, responder $res)
    {
        $pathViews     = base_path('storage/cache/views/*.php');
        $pathFramework = base_path('storage/framework/cache/*.{cache,php}');

        $files          = glob($pathViews);
        $filesFramework = glob($pathFramework, GLOB_BRACE);

        if ($files) {
            foreach ($files as $file) {
                @unlink($file);
            }
        }

        if ($filesFramework) {
            foreach ($filesFramework as $file) {
                @unlink($file);
            }
        }

        return $res->success('Cache do ecossistema limpo com sucesso!')->back();
    }
}
