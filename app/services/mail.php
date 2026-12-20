<?php

declare(strict_types=1);

use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

/**
 * Отправляет HTML-письмо указанному получателю
 *
 * @param string $to Email получателя
 * @param string $subject Тема письма
 * @param string $html_body HTML-содержимое письма
 *
 * @return void
 */
function send_email(string $to, string $subject, string $html_body): void
{
    static $mailer = null;

    if ($mailer === null) {
        $mailer = new Mailer(Transport::fromDsn(MAIL_CONFIG["dsn"]));
    }

    $message = (new Email())
        ->from(MAIL_CONFIG["from"])
        ->to($to)
        ->subject($subject)
        ->html($html_body);

    $mailer->send($message);
}
