<?php

declare(strict_types=1);

/**
 * Форматирует оставшееся время в строку вида "ЧЧ : ММ"
 *
 * @param array<string, int> $remaining_time Ассоциативный массив с часами и минутами
 *
 * @return string Отформатированная строка времени
 */
function get_view_time(array $remaining_time): string
{
    $hours_str = str_pad((string)($remaining_time[HOURS] ?? 0), 2, "0", STR_PAD_LEFT);
    $mins_str = str_pad((string)($remaining_time[MINS] ?? 0), 2, "0", STR_PAD_LEFT);

    return $hours_str . " : " . $mins_str;
}

/**
 * Форматирует числовую цену, разделяя тысячи пробелом, и опционально добавляет символ рубля
 *
 * @param int $price Сумма в рублях
 * @param bool $is_show_sigla Флаг отображения знака рубля (по умолчанию true)
 *
 * @return string Отформатированная строка с ценой
 */
function format_price(int $price, bool $is_show_sigla = true): string
{
    return sprintf("%s%s", number_format(ceil($price), 0, "", " "), $is_show_sigla ? " &#8381;" : "");
}

/**
 * Возвращает корректную форму множественного числа
 * Ограничения: только для целых чисел
 *
 * Пример использования:
 * $remaining_minutes = 5;
 * echo "Я поставил таймер на {$remaining_minutes} " .
 *     get_noun_plural_form(
 *         $remaining_minutes,
 *         "минута",
 *         "минуты",
 *         "минут"
 *     );
 * Результат: "Я поставил таймер на 5 минут"
 *
 * @param int $number Число, по которому вычисляем форму множественного числа
 * @param string $one Форма единственного числа: яблоко, час, минута
 * @param string $two Форма множественного числа для 2, 3, 4: яблока, часа, минуты
 * @param string $many Форма множественного числа для остальных чисел
 *
 * @return string Рассчитанная форма множественнго числа
 */
function get_noun_plural_form(int $number, string $one, string $two, string $many): string
{
    $mod10 = $number % 10;
    $mod100 = $number % 100;
    $result = $many;

    switch (true) {
        case ($mod100 >= 11 && $mod100 <= 20):
        case ($mod10 > 5):
            $result = $many;
            break;

        case ($mod10 === 1):
            $result = $one;
            break;

        case ($mod10 >= 2 && $mod10 <= 4):
            $result = $two;
            break;
    }

    return $result;
}

/**
 * Преобразует дату и время создания ставки в человекочитаемый относительный формат
 *
 * @param string $date Дата и время ставки в строковом формате
 *
 * @return string Отформатированное время (например, "5 минут назад" или "Вчера в 14:30")
 */
function format_bid_time(string $date): string
{
    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return "";
    }

    $diff = time() - $timestamp;

    if ($diff < MIN_IN_SECS) {
        $formatted_time = "Только что";
    } elseif ($diff < HOUR_IN_SECS) {
        $minutes = intdiv($diff, MIN_IN_SECS);
        $formatted_time = $minutes . " " . get_noun_plural_form($minutes, "минуту", "минуты", "минут") . " назад";
    } elseif ($diff < HOUR_IN_SECS * 24) {
        $hours = intdiv($diff, HOUR_IN_SECS);
        $formatted_time = $hours . " " . get_noun_plural_form($hours, "час", "часа", "часов") . " назад";
    } elseif (date("Y-m-d", $timestamp) === date("Y-m-d", strtotime("-1 day"))) {
        $formatted_time = "Вчера в " . date("H:i", $timestamp);
    } else {
        $formatted_time = date("d.m.y в H:i", $timestamp);
    }

    return $formatted_time;
}
