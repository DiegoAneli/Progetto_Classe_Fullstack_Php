<?php
declare(strict_types=1);

namespace App;

class ErrorHandler
{
    public static function register(): void
    {
        set_error_handler([self::class, 'handleError']);
        set_exception_handler([self::class, 'handleException']);
    }

    public static function handleError(int $severity, string $message, string $file, int $line): bool
    {
        if (!(error_reporting() & $severity)) {
            return false;
        }
        throw new \ErrorException($message, 0, $severity, $file, $line);
    }

    public static function handleException(\Throwable $e): void
    {
        if ($e instanceof \RuntimeException && $e->getMessage() === 'CSRF_TOKEN_INVALID') {
            self::log('WARNING', 'CSRF_TOKEN_INVALID', [
                'ip'  => $_SERVER['REMOTE_ADDR'] ?? '?',
                'uri' => $_SERVER['REQUEST_URI'] ?? '?',
                'ua'  => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
            ]);
            http_response_code(403);
            $page403 = __DIR__ . '/../public/pages/403.php';
            if (is_file($page403)) {
                require $page403;
            } else {
                echo 'Access Denied';
            }
            exit;
        }

        self::log('ERROR', get_class($e) . ': ' . $e->getMessage(), [
            'file'  => $e->getFile() . ':' . $e->getLine(),
            'ip'    => $_SERVER['REMOTE_ADDR'] ?? '?',
            'uri'   => $_SERVER['REQUEST_URI'] ?? '?',
            'ua'    => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 200),
            'trace' => $e->getTraceAsString(),
        ]);

        http_response_code(500);

        if (defined('APP_ENV') && APP_ENV === 'dev') {
            echo '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
        } else {
            $page500 = __DIR__ . '/../public/pages/500.php';
            if (is_file($page500)) {
                require $page500;
            } else {
                echo 'Internal Server Error';
            }
        }
    }

    public static function log(string $level, string $message, array $context = []): void
    {
        $dir = defined('LOG_DIR') ? LOG_DIR : __DIR__ . '/../logs';
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }

        $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message;

        $inline = [];
        foreach ($context as $key => $value) {
            if ($key === 'trace') {
                continue;
            }
            $val      = (string) $value;
            $inline[] = $key . '=' . (str_contains($val, ' ') ? '"' . $val . '"' : $val);
        }
        if (!empty($inline)) {
            $line .= ' | ' . implode(' ', $inline);
        }
        $line .= "\n";

        if (!empty($context['trace'])) {
            $line .= $context['trace'] . "\n";
        }

        file_put_contents($dir . '/app-' . date('Y-m-d') . '.log', $line, FILE_APPEND | LOCK_EX);
    }
}
