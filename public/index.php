<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Tentukan lokasi autoload
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Registrasi Autoloader
require __DIR__.'/../vendor/autoload.php';

// Menjalankan Aplikasi
$app = require_once __DIR__.'/../bootstrap/app.php';

$request = Request::capture();
$response = $app->handle($request);
$response->send();
$app->terminate($request, $response);