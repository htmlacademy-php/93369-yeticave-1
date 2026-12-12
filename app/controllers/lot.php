<?php

declare(strict_types=1);

$lot_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$lot = (is_int($lot_id) && $lot_id > 0) ? get_lot_by_id($lot_id) : null;

if (empty($lot)) {
    render_error_page(404);
}

$lot["lot_id"] = $lot_id;
$max_bid = get_max_bid_by_lot_id($lot_id);
$lot["current_bid"] = $max_bid > 0 ? $max_bid : (int)($lot["start_price"] ?? 0);
$lot["min_bid"] = $lot["current_bid"] + (int)($lot["bid_step"] ?? 0);
$lot["bids"] = get_bids_by_lot_id($lot_id);

$user = $_SESSION["user"] ?? [];
$user_id = (int)($user["id"] ?? 0);
$last_bid_user_id = (int)($lot["bids"][0]["user_id"] ?? 0);
$expiry_timestamp = strtotime((string)($lot["expiry_date"] ?? ""));

$lot["can_bid"] = is_auth()
    && (int)($lot["seller_id"] ?? 0) !== $user_id
    && $expiry_timestamp !== false
    && $expiry_timestamp > time()
    && $last_bid_user_id !== $user_id;

$lot["error"] = "";
$lot["cost"] = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    if (!$lot["can_bid"]) {
        header("Location: /lot?id=" . $lot_id);
        exit();
    }

    $lot["cost"] = trim((string)($_POST["cost"] ?? ""));

    if ($lot["cost"] === "") {
        $lot["error"] = "Введите вашу ставку";
    } elseif (!ctype_digit($lot["cost"]) || (int)$lot["cost"] <= 0) {
        $lot["error"] = "Ставка должна быть целым положительным числом";
    } elseif ((int)$lot["cost"] < $lot["min_bid"]) {
        $lot["error"] = "Ставка не должна быть меньше " . format_price($lot["min_bid"]);
    }

    if ($lot["error"] === "") {
        add_bid([
            "amount" => (int)($lot["cost"] ?? 0),
            "user_id" => $user_id,
            "lot_id" => $lot_id,
        ]);

        header("Location: /lot?id=" . $lot_id);
        exit();
    }
}

$categories = get_categories();
$nav_list = include_template("templates/nav_list.php", compact("categories"));
$lot["nav_list"] = $nav_list;
$lot["remaining_time"] = include_template("templates/remaining_time.php", $lot);

$content = include_template("pages/lot.php", $lot);
$title = (string)($lot["title"] ?? "");

render_page($content, $title, compact("nav_list"));
