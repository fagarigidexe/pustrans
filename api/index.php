<?php

try {
    foreach (
        [
            '/tmp/storage/framework/views',
            '/tmp/storage/framework/cache/data',
            '/tmp/storage/framework/sessions',
            '/tmp/storage/bootstrap/cache',
            '/tmp/storage/logs',
        ] as $dir
    ) {
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    $_ENV['APP_STORAGE'] = '/tmp/storage';
    $_SERVER['APP_STORAGE'] = '/tmp/storage';
    putenv('APP_STORAGE=/tmp/storage');

    if (empty($_ENV['LOG_CHANNEL']) && empty(getenv('LOG_CHANNEL'))) {
        $_ENV['LOG_CHANNEL'] = 'stderr';
        $_SERVER['LOG_CHANNEL'] = 'stderr';
        putenv('LOG_CHANNEL=stderr');
    }

    require __DIR__ . '/../public/index.php';
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'BOOT_ERROR: ' . $e->getMessage() . PHP_EOL;
    echo 'FILE: ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
}
