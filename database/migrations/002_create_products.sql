-- =============================================================================
-- Migration 002 — Crea tabella products
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- Colonne validate leggendo classes/Product.php:
--   findById (riga 17), create (riga 41), findAll (riga 68), findAllActive (riga 90)
-- is_active: MySQL non ha BOOLEAN nativo; TINYINT(1) è la convenzione standard.
-- file_path e image_path: attualmente NULL (nessun upload implementato); usati in MOD10.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `products` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(150)     NOT NULL,
    `description` TEXT             NULL,
    `price`       DECIMAL(10,2)    NOT NULL,
    -- soft-delete: 1=attivo, 0=disattivato (classes/Product.php:setActive)
    `is_active`   TINYINT(1)       NOT NULL DEFAULT 1,
    -- percorso relativo al file digitale scaricabile (MOD10)
    `file_path`   VARCHAR(255)     NULL,
    -- percorso immagine prodotto (classes/Product.php:findAllActive:90)
    `image_path`  VARCHAR(255)     NULL,
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    -- Indice per query WHERE is_active = 1 (classes/Product.php:findAllActive:87)
    INDEX `idx_products_is_active` (`is_active`)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
