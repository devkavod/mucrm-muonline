<?php

namespace MUCRM\shared\jobs;

use MUCRM\engine\mail\mailer;
use MUCRM\engine\queue\job;
use MUCRM\shared\mailers\recovery_mail;

/**
 * Job da fila que envia o e-mail de recuperação de senha (recovery_mail).
 *
 * Despachado pelo fluxo "Esqueci minha senha" com os dados da conta em $data: email, memb_name,
 * memb___id e memb__pwd.
 */
class send_email_recovery extends job
{
    public string $queue = 'email';

    /** Envia o e-mail para $data['email']. */
    public function handle(): void
    {
        mailer::send(
            $this->data['email'],
            new recovery_mail(
                $this->data['memb_name'],
                $this->data['memb___id'],
                $this->data['memb__pwd']
            )
        );
    }
}
