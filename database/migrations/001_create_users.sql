-- =============================================================================
-- Migration 001 — Crea tabella users
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- Nota: role ENUM usa 'client' (non 'customer') in linea con il codice PHP
-- (classes/User.php:150, ui/page/register.php:70, helpers/auth.php:53).
-- =============================================================================

CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)     NOT NULL,
    -- 190 caratteri: limite sicuro per indice UNIQUE su utf8mb4 con InnoDB pre-Barracuda
    `email`      VARCHAR(190)     NOT NULL,
    -- 255 char: compatibile con bcrypt (60) e Argon2 (97+); spazio per algoritmi futuri
    `password`   VARCHAR(255)     NOT NULL,
    `role`       ENUM('client','admin') NOT NULL DEFAULT 'client',
    `created_at` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_users_name`  (`name`),
    UNIQUE KEY `uk_users_email` (`email`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
