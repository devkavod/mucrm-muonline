<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\{request, responder};
use MUCRM\http\handler;

/**
 * Troca de senha da conta (/user/password). Só funciona com config user.alter_password ligado.
 */
class password_handler extends handler
{
    protected string $layout = "_layouts.app";

    /** Volta para a página anterior se user.alter_password estiver desligado. */
    public function __construct()
    {
        if (!config('user.alter_password', true)) {
            res()->back();
        }
    }
    /**
     * Exibe o formulário de alteração de senha do usuário.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function index(request $req, responder $res)
    {
        return $this->view("user.password")->title('Trocar Senha');
    }

    /**
     * Valida e atualiza a senha da conta do usuário.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function update(request $req, responder $res)
    {
        $validate = $req->check([
            'old_password' => 'required|min:1|alphanumeric|max:10|string',
            'password'     => 'required|min:1|alphanumeric|max:10|string|',
        ], [
            'old_password.required'     => 'A senha antiga é obrigatória.',
            'old_password.min'          => 'A senha antiga deve ter pelo menos 1 caractere.',
            'old_password.max'          => 'A senha antiga deve ter no máximo 10 caracteres.',
            'old_password.alphanumeric' => 'A senha antiga deve ser alfanumérica.',
            'old_password.string'       => 'A senha antiga deve ser uma string.',
            'password.required'         => 'A nova senha é obrigatória.',
            'password.min'              => 'A nova senha deve ter pelo menos 1 caractere.',
            'password.max'              => 'A nova senha deve ter no máximo 10 caracteres.',
            'password.alphanumeric'     => 'A nova senha deve ser alfanumérica.',
            'password.string'           => 'A nova senha deve ser uma string.',
        ]);

        $user = auth();

        if ($validate['old_password'] != $user->memb__pwd) {
            return $res->error('Sua senha antiga está errada.')->back();
        }

        if ($validate['old_password'] == $validate['password']) {
            return $res->warning('A nova senha não pode ser igual a antiga.')->back();
        }

        $user->memb__pwd = $validate["password"];
        $user->save();

        return $res->success('Senha atualizada')->back();
    }
}
