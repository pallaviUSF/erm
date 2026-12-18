<?php

// Vercel's file system is read-only except /tmp
$storage = '/tmp/storage';

foreach ([
    "$storage/app/public",
    "$storage/framework/cache/data",
    "$storage/framework/sessions",
    "$storage/framework/views",
    "$storage/logs",
] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

foreach ([
    'APP_CONFIG_CACHE'   => '/tmp/config.php',
    'APP_EVENTS_CACHE'   => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE'   => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => "$storage/framework/views",
] as $key => $value) {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv("$key=$value");
}

if (isset($_GET['debug'])) {
    header('Content-Type: text/plain');
    ini_set('display_errors', 1);
    error_reporting(E_ALL);

    try {
        require __DIR__ . '/../vendor/autoload.php';
        $app = require __DIR__ . '/../bootstrap/app.php';
        $app->useStoragePath('/tmp/storage');
        echo "PHP " . PHP_VERSION . "\n";
        echo "pdo_pgsql: " . (extension_loaded('pdo_pgsql') ? 'yes' : 'NO') . "\n";
        echo "APP_KEY set: " . (getenv('APP_KEY') ? 'yes' : 'NO') . "\n\n";

        foreach ([
            \Illuminate\Foundation\Bootstrap\LoadEnvironmentVariables::class,
            \Illuminate\Foundation\Bootstrap\LoadConfiguration::class,
            \Illuminate\Foundation\Bootstrap\RegisterFacades::class,
            \Illuminate\Foundation\Bootstrap\RegisterProviders::class,
            \Illuminate\Foundation\Bootstrap\BootProviders::class,
        ] as $step) {
            try {
                $app->bootstrapWith([$step]);
                echo "OK    $step\n";
            } catch (Throwable $e) {
                echo "FAIL  $step\n";
                echo get_class($e) . ': ' . $e->getMessage() . "\n";
                echo $e->getFile() . ':' . $e->getLine() . "\n";
                break;
            }
        }
    } catch (Throwable $e) {
        echo get_class($e) . ': ' . $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine();
    }
    exit;
}

require __DIR__ . '/../public/index.php';