<?php

declare(strict_types=1);

/**
 * Экранирует специальные HTML-символы в строке для безопасного вывода в шаблон
 *
 * @param string|int|float|null $value Исходное значение
 *
 * @return string Безопасная строка с преобразованными HTML-сущностями
 */
function esc(string|int|float|null $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

/**
 * Проверяет, авторизован ли текущий пользователь
 * и существует ли он в базе данных
 *
 * @return bool true, если пользователь вошел в систему и найден в БД, иначе false
 */
function is_auth(): bool
{
    $user = $_SESSION["user"] ?? null;

    if (!is_array($user) || !isset($user["id"])) {
        return false;
    }

    if (!is_user_by_id((int)$user["id"])) {
        unset($_SESSION["user"]);
        return false;
    }

    return true;
}

/**
 * Возвращает данные текущего авторизованного пользователя из сессии
 *
 * @return array<string, mixed>|null Ассоциативный массив с данными пользователя или null, если он не авторизован
 */
function get_auth_user(): ?array
{
    return $_SESSION["user"] ?? null;
}

/**
 * Ограничивает доступ к странице только для авторизованных пользователей (иначе выводит ошибку 403)
 *
 * @return void
 */
function require_auth(): void
{
    if (!is_auth()) {
        render_error_page(403);
    }
}

/**
 * Ограничивает доступ к странице только для неавторизованных гостей (иначе выводит ошибку 403)
 *
 * @return void
 */
function require_guest(): void
{
    if (is_auth()) {
        render_error_page(403);
    }
}
