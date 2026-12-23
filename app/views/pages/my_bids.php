<?php

/** @var string $nav_list */
/** @var array $bids */
/** @var int $user_id */

echo $nav_list;

?>
<section class="rates container">
    <h2>Мои ставки</h2>
    <?php if (!empty($bids)): ?>
        <table class="rates__list">
            <?php foreach ($bids as $bid): ?>
                <?php
                $is_win = (int)($bid["buyer_id"] ?? 0) === $user_id;
                $expiry_date = (string)($bid["expiry_date"] ?? "");
                $expiry_timestamp = strtotime($expiry_date);
                $is_expired = $expiry_timestamp !== false && $expiry_timestamp <= time();

                $item_class = "";
                if ($is_win) {
                    $item_class = "rates__item--win";
                } elseif ($is_expired) {
                    $item_class = "rates__item--end";
                }

                $lot_id = (int)($bid["lot_id"] ?? 0);
                $title = (string)($bid["title"] ?? "");
                ?>
                <tr class="rates__item <?= $item_class ?>">
                    <td class="rates__info">
                        <div class="rates__img">
                            <img src="<?= esc($bid["image_url"] ?? "") ?>" width="54" height="40" alt="<?= esc($title) ?>">
                        </div>
                        <?php if ($is_win): ?>
                            <div>
                                <h3 class="rates__title"><a href="/lot?id=<?= $lot_id ?>"><?= esc($title) ?></a></h3>
                                <p><?= esc($bid["seller_contacts"] ?? "") ?></p>
                            </div>
                        <?php else: ?>
                            <h3 class="rates__title"><a href="/lot?id=<?= $lot_id ?>"><?= esc($title) ?></a></h3>
                        <?php endif; ?>
                    </td>
                    <td class="rates__category">
                        <?= esc($bid["category_name"] ?? "") ?>
                    </td>
                    <td class="rates__timer">
                        <?php if ($is_win): ?>
                            <div class="timer timer--win">Ставка выиграла</div>
                        <?php elseif ($is_expired): ?>
                            <div class="timer timer--end">Торги окончены</div>
                        <?php else: ?>
                            <?= include_template("templates/remaining_time.php", [
                                "expiry_date" => $expiry_date,
                                "timer_class" => "",
                            ]) ?>
                        <?php endif; ?>
                    </td>
                    <td class="rates__price">
                        <?= format_price((int)($bid["amount"] ?? 0)) ?>
                    </td>
                    <td class="rates__time">
                        <?= esc(format_bid_time((string)($bid["created_at"] ?? ""))) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>У вас пока нет ни одной ставки.</p>
    <?php endif; ?>
</section>