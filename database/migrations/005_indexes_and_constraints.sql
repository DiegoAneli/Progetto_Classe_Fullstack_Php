-- =============================================================================
-- Migration 005 — Indici aggiuntivi su bookings e purchases
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- Nota: gli indici sulle colonne FK (user_id, product_id) sono già creati
-- implicitamente da InnoDB nel momento in cui viene dichiarato il CONSTRAINT.
-- Questa migration aggiunge solo indici non-PK, non-UK, non-FK documentati
-- da query reali nel codice applicativo.
-- Ogni indice riporta in commento il file:riga PHP che lo motiva.
-- =============================================================================

-- bookings.scheduled_date
-- Motivazione: ORDER BY scheduled_date DESC in classes/Booking.php:49
--              ORDER BY scheduled_date DESC in classes/Booking.php:68-75
CREATE INDEX `idx_bookings_scheduled_date`
    ON `bookings` (`scheduled_date`);

-- bookings.status
-- Motivazione: CASE b.status WHEN 'pending' THEN 1 ... in classes/Booking.php:69-74
--              filtro per status in admin/bookings.php (pannello admin)
--              Booking::countByStatus (classes/Booking.php:172)
CREATE INDEX `idx_bookings_status`
    ON `bookings` (`status`);

-- purchases.status
-- Motivazione: WHERE status = "paid" in classes/Purchase.php:126 (totalRevenue)
--              WHERE status = "paid" in classes/Purchase.php:157 (spendingByProductForUser)
--              WHERE status = "paid" in classes/Purchase.php:175 (revenueByProduct)
CREATE INDEX `idx_purchases_status`
    ON `purchases` (`status`);

-- purchases.created_at
-- Motivazione: ORDER BY pu.created_at DESC in classes/Purchase.php:72 (findByUserId)
--              ORDER BY pu.created_at DESC in classes/Purchase.php:93 (findAll)
CREATE INDEX `idx_purchases_created_at`
    ON `purchases` (`created_at`);
