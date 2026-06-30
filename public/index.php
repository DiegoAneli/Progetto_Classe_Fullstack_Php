<?php
declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri    = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

if (defined('BASE_URL') && BASE_URL !== '' && strpos($uri, BASE_URL) === 0) {
    $uri = substr($uri, strlen(BASE_URL)) ?: '/';
}

if ($uri !== '/' && substr($uri, -1) === '/') {
    $uri = rtrim($uri, '/');
}

\App\SecurityHeaders::apply();

$csrfExempt = [
    // 'POST /webhook/stripe',  // placeholder MOD7
];

if ($method === 'POST' && !in_array($method . ' ' . $uri, $csrfExempt, true)) {
    \App\Csrf::enforce();
}

\App\Session::touch();

$routes = require __DIR__ . '/../config/routes.php';
$key    = $method . ' ' . $uri;

if (!isset($routes[$key])) {
    http_response_code(404);
    require __DIR__ . '/pages/404.php';
    exit;
}

$handler = __DIR__ . '/pages/' . $routes[$key];
if (!is_file($handler)) {
    http_response_code(500);
    error_log("Handler mancante: $handler");
    echo 'Internal Server Error';
    exit;
}

require $handler;
