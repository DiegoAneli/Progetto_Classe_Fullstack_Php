<?php
declare(strict_types=1);

namespace App;

class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function regenerate(): string
    {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['_csrf_token'];
    }

    public static function check(?string $submitted): bool
    {
        if ($submitted === null || $submitted === '') {
            return false;
        }
        $stored = $_SESSION['_csrf_token'] ?? null;
        if ($stored === null) {
            return false;
        }
        return hash_equals($stored, $submitted);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8')
            . '">';
    }

    public static function enforce(): void
    {
        $submitted = $_POST['_csrf'] ?? null;
        if (!self::check($submitted)) {
            throw new \RuntimeException('CSRF_TOKEN_INVALID');
        }
    }
}
