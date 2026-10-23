
<?php

namespace MUCRM\engine\mail;

use PHPMailer\PHPMailer\PHPMailer;

class mailer
{
    public static function send(
        string $to,
        mail $mail
    ): bool {

        $phpMailer = new PHPMailer(true);

        $phpMailer->isSMTP();

        $phpMailer->Host = config('system.mail.host');
        $phpMailer->Port = (int) config('system.mail.port');

        $phpMailer->SMTPAuth = true;
        $phpMailer->Username = config('system.mail.username');
        $phpMailer->Password = config('system.mail.password');

        $phpMailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;

        $phpMailer->Timeout = 15;

        $phpMailer->setFrom(
            config('system.mail.from.address'),
            config('system.mail.from.name')
        );

        $phpMailer->addAddress($to);

        $phpMailer->CharSet = 'UTF-8';

        $phpMailer->isHTML(true);

        $phpMailer->Subject = $mail->subject();

        $phpMailer->Body = $mail->render();

        return $phpMailer->send();
    }
}
