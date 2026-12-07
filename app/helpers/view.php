<?php

declare(strict_types=1);

/**
 * Подключает шаблон, передает туда данные и возвращает итоговый HTML контент
 * @param string $name Путь к файлу шаблона относительно папки templates
 * @param array $data Ассоциативный массив с данными для шаблона
 * @return string Итоговый HTML
 */
function include_template(string $name, array $data = []): string
{
    $name = APP_PATH . '/views/' . ltrim($name, '/');
    $result = '';

    if (!is_readable($name)) {
        return $result;
    }

    ob_start();
    extract($data);
    require $name;

    $result = ob_get_clean();

    return $result;
}

/**
 * Оборачивает контент страницы в основной макет (layout) и выводит результат на экран
 *
 * @param string $content Сформированный HTML-контент внутренней страницы
 * @param string $title Заголовок страницы (тег title)
 * @param array<string, mixed> $options Дополнительные параметры макета (styles, scripts, nav_list, container)
 *
 * @return void
 */
function render_page(string $content, string $title, array $options = []): void
{
    $nav_list = $options["nav_list"] ?? include_template("templates/nav_list.php", [
        "categories" => $options["categories"] ?? get_categories(),
    ]);

    $defaults = [
        "container" => "",
        "styles" => [],
        "scripts" => [],
    ];

    $layout_data = array_merge(
        $defaults,
        compact("title", "content", "nav_list"),
        $options
    );

    $layout = include_template("layouts/layout.php", $layout_data);

    print($layout);
}

/**
 * Устанавливает HTTP-код ошибки, рендерит соответствующую страницу ошибки и завершает выполнение скрипта
 *
 * @param int $err Код HTTP-ошибки (например, 403 или 404)
 *
 * @return void
 */
function render_error_page(int $err): void
{
    http_response_code($err);
    $error = (string)$err;
    $title = 'Ошибка ' . $error;
    $categories = get_categories();
    $nav_list = include_template("templates/nav_list.php", compact("categories"));
    $content = include_template("errors/" . $error . ".php", compact("nav_list"));
    render_page($content, $title, compact("nav_list"));
    exit;
}

/**
 * Формирует массив номеров страниц и разделителей ('...') для отображения в пагинации
 *
 * @param int $current_page Номер текущей активной страницы
 * @param int $pages_count Общее количество страниц
 * @param int $max_items Максимальное количество отображаемых элементов пагинации
 *
 * @return array<int, int|string> Список номеров страниц и разделителей
 */
function get_pagination_items(int $current_page, int $pages_count, int $max_items = 7): array
{
    if ($pages_count <= 1) {
        return [];
    }

    if ($pages_count <= $max_items) {
        return range(1, $pages_count);
    }

    $max_items = max(5, $max_items);

    if ($current_page <= $max_items - 3) {
        return [...range(1, $max_items - 2), '...', $pages_count];
    }

    if ($current_page >= $pages_count - ($max_items - 4)) {
        return [1, '...', ...range($pages_count - ($max_items - 3), $pages_count)];
    }

    $middle_count = $max_items - 4;
    $left = $current_page - (int)floor(($middle_count - 1) / 2);
    $right = $left + $middle_count - 1;

    return [1, '...', ...range($left, $right), '...', $pages_count];
}

/**
 * Рассчитывает смещение (offset) для SQL-запроса и генерирует готовый HTML-блок пагинации
 *
 * @param int $total_items Общее количество записей
 * @param int $page_items Количество записей на одной странице
 * @param string $base_url Базовый URL для формирования ссылок пагинации
 * @param array<string, mixed> $query_params Дополнительные GET-параметры для сохранения в ссылках
 *
 * @return array{0: int, 1: string} Кортеж из числового смещения ($offset) и HTML-кода пагинации ($html)
 */
function get_pagination(int $total_items, int $page_items, string $base_url, array $query_params = []): array
{
    $pages_count = (int)ceil($total_items / $page_items);
    $current_page = max(1, (int)($_GET["page"] ?? 1));

    if ($pages_count > 0 && $current_page > $pages_count) {
        $current_page = $pages_count;
    }

    $offset = ($current_page - 1) * $page_items;
    $pages = get_pagination_items($current_page, $pages_count, 7);

    $html = include_template("templates/pagination.php", [
        "pages" => $pages,
        "pages_count" => $pages_count,
        "current_page" => $current_page,
        "base_url" => $base_url,
        "query_params" => $query_params,
    ]);

    return [$offset, $html];
}
