<?php
declare(strict_types=1);

namespace App;

class RateLimit
{
    public static function check(string $endpoint, int $maxAttempts, int $windowSeconds): bool
    {
        if (defined('RATE_LIMIT_ENABLED') && !RATE_LIMIT_ENABLED) {
            return true;
        }

        $cutoff = date('Y-m-d H:i:s', time() - $windowSeconds);
        $stmt   = Db::connect()->prepare(
            'SELECT COUNT(*) FROM rate_limit_attempts
             WHERE ip = :ip AND endpoint = :endpoint AND attempted_at >= :cutoff'
        );
        $stmt->execute([
            ':ip'       => self::clientIp(),
            ':endpoint' => $endpoint,
            ':cutoff'   => $cutoff,
        ]);
        return ((int) $stmt->fetchColumn()) < $maxAttempts;
    }

    public static function record(string $endpoint): void
    {
        if (defined('RATE_LIMIT_ENABLED') && !RATE_LIMIT_ENABLED) {
            return;
        }

        $stmt = Db::connect()->prepare(
            'INSERT INTO rate_limit_attempts (ip, endpoint) VALUES (:ip, :endpoint)'
        );
        $stmt->execute([':ip' => self::clientIp(), ':endpoint' => $endpoint]);
    }

    public static function retryAfter(string $endpoint, int $maxAttempts, int $windowSeconds): int
    {
        $cutoff = date('Y-m-d H:i:s', time() - $windowSeconds);
        $stmt   = Db::connect()->prepare(
            'SELECT MIN(attempted_at) FROM rate_limit_attempts
             WHERE ip = :ip AND endpoint = :endpoint AND attempted_at >= :cutoff'
        );
        $stmt->execute([
            ':ip'       => self::clientIp(),
            ':endpoint' => $endpoint,
            ':cutoff'   => $cutoff,
        ]);
        $oldest = $stmt->fetchColumn();
        if (!$oldest) {
            return 0;
        }
        return max(0, (int) strtotime((string) $oldest) + $windowSeconds - time());
    }

    private static function clientIp(): string
    {
        // Solo REMOTE_ADDR: non leggere X-Forwarded-For senza un reverse proxy noto e validato (rischio spoofing)
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}
