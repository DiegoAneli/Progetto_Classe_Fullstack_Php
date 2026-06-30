-- =============================================================================
-- Migration 004 — Crea tabella bookings
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- Colonne validate leggendo classes/Booking.php:
--   create (riga 90), findById (riga 24), updateStatus (riga 116),
--   findByUserId (riga 46), findAll (riga 63), findRecent (riga 195)
--
-- scheduled_date: DATE (non DATETIME). Il form usa <input type="date"> che
-- produce YYYY-MM-DD; il confronto PHP usa date('Y-m-d')
-- (customer/bookings_client.php:186,26). Verificare con DESCRIBE sul DB locale.
--
-- status ENUM: valori da classes/Booking.php:109
--   in_array($status, ['pending','accepted','rejected','completed'], true)
-- Il valore 'cancelled' non è presente nel codice PHP corrente (il cliente
-- cancella con DELETE, non con un cambio di status). Vedere DIVERGENZE.md.
--
-- payment_ref, price_paid: colonne presenti nel DB ma NON usate dal codice PHP
-- attuale (nessuna SELECT o INSERT in classes/Booking.php). Mantenute perché
-- il DB le contiene; saranno rivalutate in MOD7.
-- TODO MOD7: valutare tabella payments separata invece di duplicare questi
-- campi tra bookings e purchases.
--
-- updated_at: la colonna viene aggiornata automaticamente da ON UPDATE
-- CURRENT_TIMESTAMP. Booking::updateStatus non include updated_at nella SET
-- clause (classes/Booking.php:116-119) e conta su questo comportamento.
--
-- FK ON DELETE CASCADE su user_id:
--   Le prenotazioni non hanno valore contabile autonomo come gli acquisti.
--   Se l'utente viene cancellato tramite flusso GDPR, le sue prenotazioni
--   possono sparire. Se esiste un pagamento associato, quel record è su
--   purchases (con RESTRICT) o sulla futura tabella payments.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `bookings` (
    `id`             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED     NOT NULL,
    -- DATE (non DATETIME): input type="date" → YYYY-MM-DD
    `scheduled_date` DATE             NOT NULL,
    `scheduled_time` TIME             NOT NULL,
    -- note opzionali del cliente (classes/Booking.php:create:99)
    `notes`          TEXT             NULL,
    `status`         ENUM('pending','accepted','rejected','completed') NOT NULL DEFAULT 'pending',
    -- nota dell'admin su accettazione/rifiuto (classes/Booking.php:updateStatus)
    `admin_note`     TEXT             NULL,
    -- TODO MOD7: ridondanza con purchases, valutare tabella payments separata
    `payment_ref`    VARCHAR(64)      NULL,
    -- TODO MOD7: ridondanza con purchases, valutare tabella payments separata
    `price_paid`     DECIMAL(10,2)    NULL,
    `created_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- aggiornato automaticamente; Booking::updateStatus non setta questa colonna
    `updated_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),

    -- FK: prenotazione -> utente. CASCADE: se l'utente viene rimosso (GDPR),
    -- le sue prenotazioni sono prive di significato e possono essere eliminate.
    CONSTRAINT `fk_bookings_user`
        FOREIGN KEY (`user_id`)
        REFERENCES `users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
