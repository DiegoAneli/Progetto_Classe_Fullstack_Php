<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Rome');

require_once __DIR__ . '/config/config.php';

spl_autoload_register(function (string $class): void {
    $prefix  = 'App\\';
    $baseDir = __DIR__ . '/src/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file     = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require_once __DIR__ . '/helpers/auth.php';
require_once __DIR__ . '/helpers/form.php';

\App\ErrorHandler::register();

\App\Session::start();
