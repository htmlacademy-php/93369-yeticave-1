<?php

declare(strict_types=1);

/**
 * Проверяет, зарегистрирован ли в базе данных пользователь с указанным email
 *
 * @param string $email Электронная почта для проверки
 *
 * @return bool true, если пользователь с таким email уже существует, иначе false
 */
function is_user_email_exists(string $email): bool
{
    $sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
    $rows = db_get_query_result($sql, [$email]);

    return count($rows) > 0;
}

/**
 * Регистрирует нового пользователя в базе данных и возвращает его ID
 *
 * @param array{email: string, name: string, password_hash: string, contacts: string} $user_data Данные нового пользователя
 *
 * @return int Идентификатор созданного пользователя
 */
function add_user(array $user_data): int
{
    $sql = "INSERT INTO users (email, name, password_hash, contacts)
            VALUES (?, ?, ?, ?)";

    $new_user_id = db_insert_query_result($sql, [
        $user_data["email"] ?? "",
        $user_data["name"] ?? "",
        $user_data["password_hash"] ?? "",
        $user_data["contacts"] ?? "",
    ]);

    return $new_user_id;
}

/**
 * Находит пользователя в базе данных по адресу электронной почты
 *
 * @param string $email Электронная почта пользователя
 *
 * @return array<string, mixed> Ассоциативный массив с данными пользователя или пустой массив, если пользователь не найден
 */
function get_user_by_email(string $email): array
{
    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $user = db_get_query_result($sql, [$email]);

    return $user[0] ?? [];
}

/**
 * Проверяет, существует ли в базе данных пользователь с указанным ID
 *
 * @param int $id Идентификатор пользователя для проверки
 *
 * @return bool true, если пользователь с таким ID существует, иначе false
 */
function is_user_by_id(int $id): bool
{
    $sql = "SELECT id FROM users WHERE id = ? LIMIT 1";
    $rows = db_get_query_result($sql, [$id]);

    return count($rows) > 0;
}
