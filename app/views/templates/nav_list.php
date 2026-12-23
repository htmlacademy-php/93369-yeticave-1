<?php

/** @var array $categories */
/** @var int|null $category_id */

$active_category_id = $category_id ?? 0;

?>

<nav class="nav">
    <ul class="nav__list container">
        <?php foreach ($categories as $category): ?>
            <?php $current_id = (int)($category["id"] ?? 0); ?>
            <li class="nav__item <?= $current_id === $active_category_id ? "nav__item--current" : "" ?>">
                <a href="/all_lots?category=<?= $current_id ?>"><?= esc($category["name"] ?? "") ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>