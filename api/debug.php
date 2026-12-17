<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$_ENV['LARAVEL_STORAGE_PATH'] = '/tmp/storage';
foreach (['app/public','framework/cache/data','framework/sessions','framework/views','logs'] as $d) {
    @mkdir("/tmp/storage/$d", 0777, true);
}

try {
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo 'Bootstrap OK';
} catch (Throwable $e) {
    echo '<pre>' . get_class($e) . ': ' . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine();
}