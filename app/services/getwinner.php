<?php

declare(strict_types=1);

require_once APP_PATH . '/services/mail.php';

$expired_lots = get_expired_lots_without_winner();

if (!empty($expired_lots)) {
    $base_url = get_base_url();

    foreach ($expired_lots as $lot) {
        $lot_id = (int) $lot["id"];
        $winner = get_winning_bid_by_lot_id($lot_id);

        if (!empty($winner)) {
            set_lot_winner($lot_id, (int) $winner["user_id"]);

            $email_content = include_template("templates/email.php", [
                "user_name" => $winner["user_name"],
                "lot_name" => $lot["title"],
                "lot_url" => $base_url . "/lot?id=" . $lot_id,
                "my_bids_url" => $base_url . "/my_bids",
            ]);

            send_email($winner["user_email"], "Ваша ставка победила", $email_content);
        }
    }
}
