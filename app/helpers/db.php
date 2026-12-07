<?php

declare(strict_types=1);

/**
 * Создает подготовленное выражение на основе готового SQL запроса и переданных данных
 *
 * @param $link mysqli Ресурс соединения
 * @param $sql string SQL запрос с плейсхолдерами вместо значений
 * @param array $data Данные для вставки на место плейсхолдеров
 *
 * @return mysqli_stmt Подготовленное выражение
 */
function db_get_prepare_stmt(mysqli $link, string $sql, array $data = []): mysqli_stmt|false
{
    $stmt = mysqli_prepare($link, $sql);

    if ($stmt === false) {
        $errorMsg = 'Не удалось инициализировать подготовленное выражение: ' . mysqli_error($link);
        die($errorMsg);
    }

    if ($data) {
        $types = '';
        $stmt_data = [];

        foreach ($data as $value) {
            $type = 's';

            if (is_int($value)) {
                $type = 'i';
            } elseif (is_string($value)) {
                $type = 's';
            } elseif (is_double($value)) {
                $type = 'd';
            }

            if ($type) {
                $types .= $type;
                $stmt_data[] = $value;
            }
        }

        $values = array_merge([$stmt, $types], $stmt_data);

        $func = 'mysqli_stmt_bind_param';
        $func(...$values);

        if (mysqli_errno($link) > 0) {
            $errorMsg = 'Не удалось связать подготовленное выражение с параметрами: ' . mysqli_error($link);
            die($errorMsg);
        }
    }

    return $stmt;
}

/**
 * Выполняет SELECT-запрос к базе данных и возвращает результат в виде двумерного ассоциативного массива
 *
 * @param string $sql SQL-запрос с плейсхолдерами
 * @param array $data Данные для подстановки в запрос
 *
 * @return array<int, array<string, mixed>> Массив найденных записей
 */
function db_get_query_result(string $sql, array $data = []): array
{
    $stmt = db_get_prepare_stmt(db_get_link(), $sql, $data);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
}

/**
 * Выполняет INSERT-запрос к базе данных и возвращает ID добавленной записи
 *
 * @param string $sql SQL-запрос с плейсхолдерами
 * @param array $data Данные для вставки
 *
 * @return int Идентификатор новой записи
 */
function db_inc_query_result(string $sql, array $data = []): int
{
    $link = db_get_link();
    $stmt = db_get_prepare_stmt($link, $sql, $data);
    mysqli_stmt_execute($stmt);
    $new_lot_id = (int)mysqli_insert_id($link);

    mysqli_stmt_close($stmt);
    return $new_lot_id;
}

/**
 * Выполняет UPDATE- или DELETE-запрос к базе данных
 *
 * @param string $sql SQL-запрос с плейсхолдерами
 * @param array $data Данные для подстановки в запрос
 *
 * @return bool true при успешном выполнении запроса, иначе false
 */
function db_upd_query_result(string $sql, array $data = []): bool
{
    $stmt = db_get_prepare_stmt(db_get_link(), $sql, $data);
    $result = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    return $result;
}

/**
 * Устанавливает и кэширует единое соединение с базой данных MySQL
 *
 * @return mysqli Объект активного соединения с базой данных
 */
function db_get_link(): mysqli
{
    static $link = null;

    if ($link === null) {
        $link = mysqli_connect(...DB_CONFIG);

        if (!$link) {
            die("Error db connection: " . mysqli_connect_error());
        }

        mysqli_set_charset($link, "utf8mb4");
    }

    return $link;
}
