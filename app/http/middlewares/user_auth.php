<?php
namespace MUCRM\http\middlewares;

use MUCRM\engine\http\middleware\middleware;
use MUCRM\engine\support\auth\auth;

/**
 * middleware de sessão do painel do usuário.
 *
 * Uso: middleware => ['user']
 */
class user_auth extends middleware
{
    protected string $alias = 'user';

    public function handle(): bool
    {
        if (!auth::check('user')) {
            res()->to('/');

            return false;
        }

        return true;
    }
}
