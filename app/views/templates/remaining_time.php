<?php

/** @var string $expiry_date */
/** @var string|null $timer_class */

$remaining_time = get_time_remaining($expiry_date);
$extra_class = $timer_class ?? "lot-item__timer";

?>

<div class="<?= esc($extra_class) ?> timer <?= ($remaining_time[HOURS] ?? 0) < 1 ? "timer--finishing" : "" ?>">
    <?= get_view_time($remaining_time) ?>
</div>