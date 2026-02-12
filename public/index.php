<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

// Kernel HTTP
$kernel = $app->make(Kernel::class);

// Tangkap request
$request = Request::capture();

// Handle request
$response = $kernel->handle($request);

// Kirim response ke browser
$response->send();

// Terminate kernel
$kernel->terminate($request, $response);
