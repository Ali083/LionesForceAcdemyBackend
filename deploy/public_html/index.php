<?php

/**
 * Hostinger document root entry point.
 *
 * Upload Laravel app OUTSIDE public_html, then copy this folder into public_html.
 *
 * Example structure:
 *   /home/user/laravel/          <- full project (app, vendor, storage, ...)
 *   /home/user/domains/issbacademy.com/public_html/index.php  <- this file
 *
 * Adjust LARAVEL_ROOT if your folder name/path differs.
 */
define('LARAVEL_START', microtime(true));

$laravelRoot = dirname(__DIR__) . '/laravel';

if (! is_dir($laravelRoot)) {
    $laravelRoot = dirname(__DIR__) . '/backend';
}

if (! is_dir($laravelRoot)) {
    http_response_code(500);
    exit('Laravel root not found. Set correct path in public_html/index.php');
}

if (file_exists($maintenance = $laravelRoot . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $laravelRoot . '/vendor/autoload.php';

$app = require_once $laravelRoot . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
)->send();

$kernel->terminate($request, $response);
