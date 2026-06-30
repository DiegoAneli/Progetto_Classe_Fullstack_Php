<?php
declare(strict_types=1);

namespace App;

class SecurityHeaders
{
    public static function apply(): void
    {
        header_remove('X-Powered-By');

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['SERVER_PORT'] ?? null) == 443);

        // TODO: rimuovere 'unsafe-inline' da script-src e style-src dopo cleanup inline <script>/<style>
        $policy = implode('; ', [
            "default-src 'self'",
            "script-src 'self' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net 'unsafe-inline'",
            "style-src 'self' https://cdnjs.cloudflare.com 'unsafe-inline'",
            "img-src 'self' data: https:",
            "font-src 'self' https://cdnjs.cloudflare.com data:",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $cspEnforce = defined('CSP_ENFORCE') ? CSP_ENFORCE : 'report-only';
        if ($cspEnforce === 'enforce') {
            header('Content-Security-Policy: ' . $policy);
        } else {
            header('Content-Security-Policy-Report-Only: ' . $policy);
        }

        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), camera=(), microphone=(), payment=(self)');

        if ($isHttps) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }
}
