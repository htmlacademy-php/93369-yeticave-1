<?php

declare(strict_types=1);

/**
 * Проверяет переданную дату на соответствие формату 'ГГГГ-ММ-ДД'
 *
 * Примеры использования:
 * is_date_valid('2019-01-01'); // true
 * is_date_valid('2016-02-29'); // true
 * is_date_valid('2019-04-31'); // false
 * is_date_valid('10.10.2010'); // false
 * is_date_valid('10/10/2010'); // false
 *
 * @param string $date Дата в виде строки
 *
 * @return bool true при совпадении с форматом 'ГГГГ-ММ-ДД', иначе false
 */
function is_date_valid(string $date): bool
{
    $format_to_check = 'Y-m-d';
    $dateTimeObj = date_create_from_format($format_to_check, $date);

    $errors = [];
    return $dateTimeObj !== false && ($errors = date_get_last_errors()) === false || array_sum($errors) === 0;
    ;
}

/**
 * Вычисляет оставшееся до указанной даты время в часах и минутах
 *
 * @param string $expiry_date Дата окончания срока в строковом формате
 *
 * @return array<string, int> Ассоциативный массив с оставшимся количеством часов и минут
 */
function get_time_remaining(string $expiry_date): array
{
    $sec_diff = max(0, strtotime($expiry_date) - time());

    return [
        HOURS   => intdiv($sec_diff, HOUR_IN_SECS),
        MINS => intdiv($sec_diff, MIN_IN_SECS) % HOUR_IN_MINS
    ];
}
