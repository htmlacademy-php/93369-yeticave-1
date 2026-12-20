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
function send_email(string $to, string $subject, string $html_body, string $from = "keks@phpdemo.ru"): void
{
    static $mailer = null;

    if ($mailer === null) {
        $dsn = "smtp://7620208d8ef7ff:9cf4d36801af28@sandbox.smtp.mailtrap.io:2525";
        $mailer = new Mailer(Transport::fromDsn($dsn));
    }

    $message = (new Email())
        ->from($from)
        ->to($to)
        ->subject($subject)
        ->html($html_body);

    $mailer->send($message);
}
