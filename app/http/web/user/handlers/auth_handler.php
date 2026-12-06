<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\engine\support\auth\auth;
use MUCRM\engine\support\{rate_limiter, request, responder};

use MUCRM\http\handler;
use MUCRM\modules\account\models\user;

/**
 * Login e logout do jogador no site (POST /login, GET /user/logout), com a conta do jogo
 * (MEMB_INFO).
 */
class auth_handler extends handler
{
    /**
     * Processa a requisição de login do usuário, aplicando rate limit.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function login(request $req, responder $res)
    {
        $rateLimiter = new rate_limiter();

        $key = 'login_attempts:' . $req->ip();

        if ($rateLimiter->too_many_attempts($key, 5)) {
            $segundos = $rateLimiter->available_in($key);

            $tempoMsg = $segundos >= 60 ? floor($segundos / 60) . " " . 'minutos' : $segundos . " " . 'segundos';

            return $res->error('Tente novamente em ' . $tempoMsg . '.')->back();
        }

        $credentials = $req->check([
            "username"  => "required|string|min:4|max:10",
            "upassword" => "required|string|max:10",
        ], [
            "username.required"  => 'Informe seu login para acessar.',
            "upassword.required" => 'A senha é obrigatória.',
        ]);

        $user = user::where("memb___id", $credentials['username'])
            ->where("memb__pwd", $credentials['upassword'])
            ->first();

        if (!$user) {
            $rateLimiter->hit($key, 2);

            return $res->error('Usuário ou senha incorretos.')->back();
        }

        $rateLimiter->clear($key);

        auth::login($user);

        return $res->to('user.panel');
    }
    /**
     * Realiza o logout do usuário e redireciona para a página inicial.
     *
     * @param request $req
     * @param responder $res
     * @return mixed
     */
    public function logout(request $req, responder $res)
    {
        auth::logout();

        return $res->to("home");
    }
}
