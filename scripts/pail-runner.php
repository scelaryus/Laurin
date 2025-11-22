<?php

$artisanPath = __DIR__ . '/../artisan';

if (!file_exists($artisanPath)) {
    fwrite(STDERR, "[logs] Unable to locate artisan executable." . PHP_EOL);
    exit(1);
}

if (!function_exists('pcntl_fork')) {
    echo "[logs] The pcntl extension is not available. Laravel Pail will be skipped." . PHP_EOL;
    echo "[logs] Log streaming is disabled; monitor logs via storage/logs/laravel.log." . PHP_EOL;

    while (true) {
        sleep(60);
    }
}

passthru(sprintf('%s %s pail --timeout=0', escapeshellarg(PHP_BINARY), escapeshellarg($artisanPath)), $status);

exit($status);
