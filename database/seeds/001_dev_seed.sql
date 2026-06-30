-- =============================================================================
-- Seed 001 — Dati di sviluppo
-- Progetto: Mentoring_Platform
-- MOD: MOD2 — Schema DB tracciato
-- Data: 2026-06-25
-- =============================================================================
-- WARNING: dev-only. NON eseguire in produzione.
-- Questo file popola il DB con dati fittizi per lo sviluppo locale.
-- Tutti gli hash bcrypt sono stati generati con password_hash() DEFAULT (bcrypt).
-- Cambiare le password al primo accesso su qualsiasi ambiente non-locale.
-- =============================================================================

-- -----------------------------------------------------------------------------
-- USERS
-- -----------------------------------------------------------------------------

-- Admin di sviluppo
-- email: admin@local.test
-- password: admin_dev_only  <-- CAMBIARE AL PRIMO ACCESSO
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
(
    'Admin',
    'admin@local.test',
    '$2y$10$h7G/hAR9SwlILH9QsCL05erJpXLzHuM7FlfxbTnhQrL2zBdzanYTi',
    'admin'
);

-- Cliente di test 1
-- email: cliente1@local.test
-- password: customer_dev_1  <-- CAMBIARE AL PRIMO ACCESSO
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
(
    'Mario Rossi',
    'cliente1@local.test',
    '$2y$10$S8ZcX0eQr1NxwQ18nzjzXOEkAL/BBErnIcVwzo/iBFeA8Ta6uF6zS',
    'client'
);

-- Cliente di test 2
-- email: cliente2@local.test
-- password: customer_dev_2  <-- CAMBIARE AL PRIMO ACCESSO
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
(
    'Giulia Bianchi',
    'cliente2@local.test',
    '$2y$10$vJh4B9bRNI2I1b4B2oSupu.e5GOdFEPmIX6d101Kcm3MQRHZqSOpa',
    'client'
);

-- -----------------------------------------------------------------------------
-- PRODUCTS
-- -----------------------------------------------------------------------------

INSERT INTO `products` (`name`, `description`, `price`, `is_active`) VALUES
(
    'PHP Starter Kit',
    'Pacchetto di template PHP con architettura MVC minimale, PDO singleton, autenticazione base e struttura a cartelle pronta per il deploy. Ideale per chi vuole partire da un progetto pulito e sicuro.',
    49.00,
    1
);

INSERT INTO `products` (`name`, `description`, `price`, `is_active`) VALUES
(
    'Dashboard Admin Pro',
    'Template completo per pannello di amministrazione: gestione utenti, prodotti e ordini, grafici Chart.js, sidebar responsive con Bootstrap 5. Include documentazione di installazione.',
    99.00,
    1
);

INSERT INTO `products` (`name`, `description`, `price`, `is_active`) VALUES
(
    'Mentoring Full Stack Bundle',
    'Raccolta completa di materiali per il percorso di mentoring full-stack: slide, esercizi guidati, checklist di deploy, reference card PHP/MySQL/JS e accesso al repo privato con esempi.',
    149.00,
    1
);

-- -----------------------------------------------------------------------------
-- BOOKINGS (nessun purchases — gestito in MOD7 con gateway reale)
-- -----------------------------------------------------------------------------

-- Prenotazione in attesa (user_id=2 = Mario Rossi)
INSERT INTO `bookings` (`user_id`, `scheduled_date`, `scheduled_time`, `notes`, `status`) VALUES
(
    2,
    DATE_ADD(CURDATE(), INTERVAL 7 DAY),
    '10:00',
    'Vorrei discutere l architettura del mio progetto PHP e come strutturare il layer DB.',
    'pending'
);

-- Prenotazione accettata (user_id=3 = Giulia Bianchi)
INSERT INTO `bookings` (`user_id`, `scheduled_date`, `scheduled_time`, `notes`, `status`, `admin_note`) VALUES
(
    3,
    DATE_ADD(CURDATE(), INTERVAL 14 DAY),
    '15:00',
    'Ho bisogno di aiuto con il deploy su hosting condiviso e la configurazione Apache.',
    'accepted',
    'Confermato. Ti mando il link Zoom 30 minuti prima.'
);
