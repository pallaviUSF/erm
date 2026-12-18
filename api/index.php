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

if (isset($_GET['debug'])) {
    try {
        require __DIR__ . '/../vendor/autoload.php';
        $app = require __DIR__ . '/../bootstrap/app.php';
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        echo '<pre>';
        echo $app->bound('view') ? "view: BOUND\n" : "view: NOT BOUND\n";
        echo "Loaded providers:\n" . implode("\n", array_keys($app->getLoadedProviders()));
    } catch (Throwable $e) {
        echo '<pre>' . get_class($e) . ': ' . $e->getMessage() . "\n"
           . $e->getFile() . ':' . $e->getLine();
    }
    exit;
}

require __DIR__ . '/../public/index.php';