<?php

namespace MUCRM\http\subadm;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;
use MUCRM\modules\account\models\user;

/**
 * Login do painel do subadministrador (/painel-subadm).
 *
 * Entra com uma conta do jogo marcada como is_subadmin; a sessão subadmin_auth é conferida pelo
 * middleware subadm_auth.
 */
class auth_handler extends handler
{

    protected string $layout = 'panels.subadm._layouts.auth';
    /** GET /painel-subadm: formulário de login. */
    public function __invoke()
    {
        return $this->view("panels.subadm.auth.index");
    }

    /**
     * POST /painel-subadm/login: confere login, senha e is_subadmin e abre a sessão do subadmin.
     */
    public function auth(request $req, responder $res)
    {
        $validation = $req->check([
            'account' => 'required|string|min:3|alphanumeric|max:10',
            'password' => 'required|string|min:3|alphanumeric|max:10'
        ], [
            'account.required' => 'O campo de login é obrigatório',
            'account.min' => 'O campo de login está muito curto, precisa de 3 caracteres',
            'account.max' => 'O campo de login está muito grande, o máximo é de 10 caracteres',
            'password.required' => 'O campo de senha é obrigatório',
            'password.min' => 'O campo de senha está muito curto, precisa de 3 caracteres',
            'password.max' => 'O campo de senha está muito grande, o máximo é de 10 caracteres'
        ]);

        $admin_data = user::query()->where(function ($query) use ($validation) {
            $query->where("memb___id", $validation['account']);
            $query->where("memb__pwd", $validation['password']);
            $query->where("is_subadmin", true);
        })->first();

        if (!$admin_data) {
            return $res->with_input('account', 'Você não tem permissão para acessar este painel')->back();
        }

        session()->regenerate();
        session()->set('subadmin_auth', [
            'memb___id' => $admin_data->memb___id,
            'name' => $admin_data->memb_name,
        ]);

        return $res->success('Seja muito bem vindo')->to('subadmin.dashboard');

    }
}