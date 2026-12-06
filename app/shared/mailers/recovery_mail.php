<?php

namespace MUCRM\shared\mailers;

use MUCRM\engine\mail\mail;

/**
 * E-mail de recuperação de senha: login e senha da conta.
 *
 * Assunto "Recuperar Senha - {nome do servidor}"; corpo na view mails.recovery (tema de e-mails).
 */
class recovery_mail extends mail
{
    public function __construct(
        private string $memb_name,
        private string $memb___id,
        private string $memb__pwd
    ) {
    }

    public function subject(): string
    {
        return "Recuperar Senha - " . config('app.server.name');
    }

    public function view(): string
    {
        return 'mails.recovery';
    }

    public function data(): array
    {
        return [
            'memb_name' => $this->memb_name,
            'memb___id' => $this->memb___id,
            'memb__pwd' => $this->memb__pwd,
        ];
    }
}
