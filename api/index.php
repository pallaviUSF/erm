<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$storage = '/tmp/storage';
foreach (['app/public','framework/cache/data','framework/sessions','framework/views','logs'] as $d) {
    if (!is_dir("$storage/$d")) mkdir("$storage/$d", 0777, true);
}
@mkdir('/tmp/bootstrap/cache', 0777, true);

foreach ([
    'LARAVEL_STORAGE_PATH' => $storage,
    'APP_SERVICES_CACHE'   => '/tmp/bootstrap/cache/services.php',
    'APP_PACKAGES_CACHE'   => '/tmp/bootstrap/cache/packages.php',
    'APP_CONFIG_CACHE'     => '/tmp/bootstrap/cache/config.php',
    'APP_ROUTES_CACHE'     => '/tmp/bootstrap/cache/routes.php',
    'APP_EVENTS_CACHE'     => '/tmp/bootstrap/cache/events.php',
    'VIEW_COMPILED_PATH'   => "$storage/framework/views",
] as $k => $v) { $_ENV[$k] = $v; putenv("$k=$v"); }

try {
    require __DIR__ . '/../public/index.php';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<pre>' . get_class($e) . ': ' . $e->getMessage() . "\n"
       . $e->getFile() . ':' . $e->getLine() . "\n\n"
       . $e->getTraceAsString();
}