<?php

declare(strict_types=1);

/**
 * Возвращает список всех активных (не истекших) лотов, отсортированный от новых к старым
 *
 * @return array<int, array<string, mixed>> Массив активных лотов с названиями категорий
 */
function get_fresh_lots(): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ?
            ORDER BY lots.id DESC";

    $lots_list = db_get_query_result($sql, [date("Y-m-d H:i:s")]);

    return $lots_list;
}

/**
 * Возвращает подробную информацию о лоте по его ID
 *
 * @param int $id Идентификатор лота
 *
 * @return array<string, mixed> Ассоциативный массив с данными лота или пустой массив, если лот не найден
 */
function get_lot_by_id(int $id): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, bid_step, seller_id, 
    description, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE lots.id = ?";

    $result = db_get_query_result($sql, [$id]);
    $lot = $result[0] ?? [];

    return $lot;
}

/**
 * Создает новый лот в базе данных и возвращает его ID
 *
 * @param array{
 *     title: string,
 *     description: string,
 *     image_url: string,
 *     start_price: int,
 *     bid_step: int,
 *     expiry_date: string,
 *     category_id: int,
 *     seller_id: int
 * } $lot_data Данные нового лота
 *
 * @return int Идентификатор созданного лота
 */
function add_lot(array $lot_data): int
{
    $sql = "INSERT INTO lots (title, description, image_url, start_price, bid_step, expiry_date, category_id, seller_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $new_lot_id = db_insert_query_result($sql, [
        $lot_data["title"] ?? "",
        $lot_data["description"] ?? "",
        $lot_data["image_url"] ?? "",
        $lot_data["start_price"] ?? 0,
        $lot_data["bid_step"] ?? 0,
        $lot_data["expiry_date"] ?? "",
        $lot_data["category_id"] ?? 0,
        $lot_data["seller_id"] ?? 0,
    ]);

    return $new_lot_id;
}

/**
 * Подсчитывает количество активных лотов, соответствующих полнотекстовому поисковому запросу
 *
 * @param string $query Поисковый запрос пользователя
 *
 * @return int Количество найденных активных лотов
 */
function count_search_lots(string $query): int
{
    $sql = "SELECT COUNT(*) AS cnt
            FROM lots
            WHERE expiry_date > ? AND MATCH(title, description) AGAINST(?)";

    $result = db_get_query_result($sql, [date("Y-m-d H:i:s"), $query]);

    return (int)($result[0]["cnt"] ?? 0);
}

/**
 * Выполняет полнотекстовый поиск активных лотов с учетом пагинации
 *
 * @param string $query Поисковый запрос пользователя
 * @param int $limit Максимальное количество записей на странице
 * @param int $offset Смещение от начала выборки
 *
 * @return array<int, array<string, mixed>> Массив найденных лотов
 */
function search_lots(string $query, int $limit, int $offset): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ? AND MATCH(title, description) AGAINST(?)
            ORDER BY lots.id DESC
            LIMIT ? OFFSET ?";

    $lots_list = db_get_query_result($sql, [date("Y-m-d H:i:s"), $query, $limit, $offset]);

    return $lots_list;
}

/**
 * Подсчитывает количество активных лотов в указанной категории
 *
 * @param int $category_id Идентификатор категории
 *
 * @return int Количество активных лотов в категории
 */
function count_lots_by_category(int $category_id): int
{
    $sql = "SELECT COUNT(*) AS cnt
            FROM lots
            WHERE expiry_date > ? AND category_id = ?";

    $result = db_get_query_result($sql, [date("Y-m-d H:i:s"), $category_id]);

    return (int)($result[0]["cnt"] ?? 0);
}

/**
 * Возвращает список активных лотов указанной категории с учетом пагинации
 *
 * @param int $category_id Идентификатор категории
 * @param int $limit Максимальное количество записей на странице
 * @param int $offset Смещение от начала выборки
 *
 * @return array<int, array<string, mixed>> Массив лотов выбранной категории
 */
function get_lots_by_category(int $category_id, int $limit, int $offset): array
{
    $sql = "SELECT lots.id, title, image_url, start_price, expiry_date, name AS category_name
            FROM lots
            JOIN categories ON lots.category_id = categories.id
            WHERE expiry_date > ? AND category_id = ?
            ORDER BY lots.created_at DESC, lots.id DESC
            LIMIT ? OFFSET ?";

    $lots_list = db_get_query_result($sql, [date("Y-m-d H:i:s"), $category_id, $limit, $offset]);

    return $lots_list;
}

/**
 * Возвращает список лотов с истекшим сроком действия, для которых еще не определен победитель
 *
 * @return array<int, array<string, mixed>> Массив просроченных лотов без победителя (id и title)
 */
function get_expired_lots_without_winner(): array
{
    $sql = "SELECT id, title
            FROM lots
            WHERE buyer_id IS NULL AND expiry_date <= ?";

    $expired_lots = db_get_query_result($sql, [date("Y-m-d H:i:s")]);

    return $expired_lots;
}

/**
 * Записывает идентификатор победителя (покупателя) для указанного лота
 *
 * @param int $lot_id Идентификатор лота
 * @param int $winner_id Идентификатор пользователя-победителя
 *
 * @return bool true при успешном обновлении записи, иначе false
 */
function set_lot_winner(int $lot_id, int $winner_id): bool
{
    $sql = "UPDATE lots SET buyer_id = ? WHERE id = ?";

    return db_upd_query_result($sql, [$winner_id, $lot_id]);
}
