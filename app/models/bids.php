<?php

declare(strict_types=1);

/**
 * Возвращает список всех ставок по указанному ID лота, отсортированный от новых к старым
 *
 * @param int $id Идентификатор лота
 *
 * @return array<int, array<string, mixed>> Массив ставок с именами пользователей
 */
function get_bids_by_lot_id(int $id): array
{
    $sql = "SELECT bids.user_id, name, amount, bids.created_at
            FROM bids
            JOIN users ON bids.user_id = users.id
            WHERE lot_id = ?
            ORDER BY bids.created_at DESC";

    $bids = db_get_query_result($sql, [$id]);

    return $bids;
}

/**
 * Возвращает сумму максимальной ставки для указанного лота (или 0, если ставок нет)
 *
 * @param int $id Идентификатор лота
 *
 * @return int Сумма максимальной ставки
 */
function get_max_bid_by_lot_id(int $id): int
{
    $sql = "SELECT amount
            FROM bids
            WHERE lot_id = ?
            ORDER BY amount DESC, created_at ASC
            LIMIT 1";

    $result = db_get_query_result($sql, [$id]);
    $max_bid = (int)($result[0]['amount'] ?? 0);

    return $max_bid;
}

/**
 * Добавляет новую ставку в базу данных и возвращает её ID
 *
 * @param array{amount: int, user_id: int, lot_id: int} $bid_data Данные новой ставки
 *
 * @return int Идентификатор добавленной ставки
 */
function add_bid(array $bid_data): int
{
    $sql = "INSERT INTO bids (amount, user_id, lot_id)
            VALUES (?, ?, ?)";

    $new_bid_id = db_insert_query_result($sql, [
        $bid_data["amount"],
        $bid_data["user_id"],
        $bid_data["lot_id"],
    ]);

    return $new_bid_id;
}

/**
 * Возвращает историю всех ставок конкретного пользователя вместе с информацией о лотах и контактах продавцов
 *
 * @param int $user_id Идентификатор пользователя
 *
 * @return array<int, array<string, mixed>> Массив ставок пользователя
 */
function get_bids_by_user_id(int $user_id): array
{
    $sql = "SELECT
                bids.amount,
                bids.created_at,
                lots.id AS lot_id,
                lots.title,
                lots.image_url,
                lots.expiry_date,
                lots.buyer_id,
                categories.name AS category_name,
                users.contacts AS seller_contacts
            FROM bids
            JOIN lots ON bids.lot_id = lots.id
            JOIN categories ON lots.category_id = categories.id
            JOIN users ON lots.seller_id = users.id
            WHERE bids.user_id = ?
            ORDER BY bids.created_at DESC";

    $bids = db_get_query_result($sql, [$user_id]);

    return $bids;
}

/**
 * Находит максимальную (победную) ставку для лота и возвращает данные победителя
 *
 * @param int $lot_id Идентификатор лота
 *
 * @return array<string, mixed> Ассоциативный массив с данными победителя или пустой массив, если ставок нет
 */
function get_winning_bid_by_lot_id(int $lot_id): array
{
    $sql = "SELECT bids.user_id, users.name AS user_name, users.email AS user_email
            FROM bids
            JOIN users ON bids.user_id = users.id
            WHERE bids.lot_id = ?
            ORDER BY bids.amount DESC
            LIMIT 1";

    $result = db_get_query_result($sql, [$lot_id]);
    $winner = $result[0] ?? [];

    return $winner;
}
