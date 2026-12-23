<?php

declare(strict_types=1);

/**
 * Автоматически подключает все PHP-файлы из указанной директории
 *
 * @param string $dir Путь к директории с PHP-файлами
 *
 * @return void
 */
function require_dir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }

    foreach (glob(rtrim($dir, "/") . "/*.php") ?: [] as $file) {
        require_once $file;
    }
}
