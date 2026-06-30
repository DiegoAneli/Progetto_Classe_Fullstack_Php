<?php
declare(strict_types=1);

namespace App;

class Session
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            return;
        }

        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
               || (($_SERVER['SERVER_PORT'] ?? null) == 443);

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_name('MENTORING_SID');
        session_start();
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
        Csrf::regenerate();
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public static function touch(): void
    {
        if (!isset($_SESSION['_created_at'])) {
            $_SESSION['_created_at'] = time();
        }
        if (time() - $_SESSION['_created_at'] > 900) {
            self::regenerate();
            $_SESSION['_created_at'] = time();
        }
        $_SESSION['_last_activity'] = time();
    }

    public static function isExpired(int $idleSeconds = 1800): bool
    {
        if (!isset($_SESSION['_last_activity'])) {
            return false;
        }
        return (time() - $_SESSION['_last_activity']) > $idleSeconds;
    }
}
