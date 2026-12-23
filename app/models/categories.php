<?php

declare(strict_types=1);

/**
 * Возвращает список всех категорий лотов из базы данных
 *
 * @return array<int, array<string, mixed>> Двумерный массив категорий
 */
function get_categories(): array
{
    $sql = "SELECT * FROM categories";

    $categories = db_get_query_result($sql);

    foreach ($categories as &$category) {
        $category["id"] = (int)$category["id"];
    }
    unset($category);

    return $categories;
}
