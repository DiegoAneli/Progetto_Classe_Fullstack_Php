-- =============================================================================
-- Migration 003 — Crea tabella purchases
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- Colonne validate leggendo classes/Purchase.php:
--   simulatePurchase (riga 15), findById (riga 42), setRefunded (riga 139)
--
-- status ENUM: il codice usa solo 'paid' (simulatePurchase:16) e 'refunded'
-- (setRefunded:139). I valori 'pending' e 'failed' non sono presenti nel codice
-- attuale ma vengono anticipati per MOD4 (gateway reale con transizioni di stato).
-- Il DEFAULT è 'pending' per compatibilità col flusso futuro Stripe.
--
-- FK ON DELETE RESTRICT su user_id e product_id:
--   Un acquisto è un record storico/contabile e NON deve sparire se l'utente
--   o il prodotto vengono eliminati. La cancellazione utente passerà da un
--   flusso GDPR esplicito (MOD12) che anonimizza senza cancellare.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `purchases` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED     NOT NULL,
    `product_id`  INT UNSIGNED     NOT NULL,
    `price_paid`  DECIMAL(10,2)    NOT NULL,
    `status`      ENUM('pending','paid','refunded','failed') NOT NULL DEFAULT 'pending',
    `payment_ref` VARCHAR(64)      NULL,
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),

    -- FK: acquisto -> utente. RESTRICT: un acquisto non può diventare orfano.
    CONSTRAINT `fk_purchases_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    -- FK: acquisto -> prodotto. RESTRICT: record contabile, non va perso.
    CONSTRAINT `fk_purchases_product`
        FOREIGN KEY (`product_id`)
        REFERENCES `products` (`id`)
        ON DELETE RESTRICT
        ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
