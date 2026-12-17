<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// TEMPORARY APP_KEY DIAGNOSTICS
$key = $app['config']->get('app.key');

error_log('APP_KEY exists: '.(empty($key) ? 'NO' : 'YES'));

error_log('APP_KEY decoded length: '.strlen(
    str_starts_with($key ?? '', 'base64:')
        ? (base64_decode(substr($key, 7)) ?: '')
        : ($key ?? '')
));

error_log('APP_CIPHER: '.$app['config']->get('app.cipher'));

$app->handleRequest(Request::capture());
