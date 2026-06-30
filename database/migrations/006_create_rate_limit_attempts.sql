-- Migration 006: tabella rate_limit_attempts
-- Scopo: tracciare i tentativi per endpoint/IP per il rate limiting applicativo
-- Data: 2026-06-25
-- MOD: MOD5

CREATE TABLE IF NOT EXISTS rate_limit_attempts (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    ip           VARCHAR(45)  NOT NULL COMMENT 'IPv4 fino a 15 char, IPv6 fino a 45',
    endpoint     VARCHAR(64)  NOT NULL COMMENT 'es. POST /login',
    attempted_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_rate_limit_ip_endpoint_time (ip, endpoint, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
