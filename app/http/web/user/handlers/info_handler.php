<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\http\web\user\handlers;

use MUCRM\http\handler;
use MUCRM\modules\account\models\character;
use MUCRM\shared\services\platform_cache;

class info_handler extends handler
{
    protected string $layout = "_layouts.app";

    /**
     * Exibe as informações gerais da conta do usuário.
     * Moedas ficam frescas (view chama get_coins). Lista de chars pode atrasar TTL.
     *
     * @return mixed
     */
    public function index()
    {
        $user = auth();

        if ($user) {
            $accountId = (string) $user->memb___id;

            $characters = platform_cache::remember('user_info', 'chars:' . mb_strtolower($accountId), function () use ($accountId) {
                $rows = [];

                foreach (
                    character::select('Name', 'Avatar', 'Class')
                        ->where('AccountID', $accountId)
                        ->get() as $row
                ) {
                    $rows[] = (object) [
                        'Name'   => $row->Name,
                        'Avatar' => $row->Avatar,
                        'Class'  => $row->Class,
                    ];
                }

                return $rows;
            });

            $user->set_relation('characters', collect($characters));
        }

        $this->title('Minhas Informações');

        return $this->inertia('Account/Panel', [
            'coins'       => account() ? account()->get_coins() : [],
            'characters'  => array_values($characters ?? []),
            'classes'     => config('character.classes'),
            'alter_email' => (bool) config('user.alter_email', true),
            'alter_password' => (bool) config('user.alter_password', true),
            'alter_pid'   => (bool) config('user.alter_personalid', true),
        ]);
    }
}
