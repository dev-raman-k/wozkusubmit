<?php

define('LARAVEL_START', microtime(true));

if (file_exists(__DIR__.'/../vendor/autoload.php')) {
    require __DIR__.'/../vendor/autoload.php';
} else {
    http_response_code(500);
    die('Laravel bootstrap file not found. Run "composer install".');
}

if (file_exists($bootstrap = __DIR__.'/../bootstrap/app.php')) {
    $app = require $bootstrap;
    $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
    $response = $kernel->handle(
        $request = Illuminate\Http\Request::capture()
    );
    $response->send();
    $kernel->terminate($request, $response);
} else {
    http_response_code(500);
    die('Bootstrap file not found.');
}
