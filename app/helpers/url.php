<?php

declare(strict_types=1);

/**
 * Возвращает базовый URL текущего сайта (схему и хост)
 *
 * @return string
 */
function get_base_url(): string
{
    $scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"] ?? "localhost";

    return $scheme . "://" . $host;
}
