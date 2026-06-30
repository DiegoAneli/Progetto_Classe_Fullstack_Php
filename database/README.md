# Database — Mentoring_Platform

Questa cartella contiene tutte le migration SQL, i seed di sviluppo e gli snapshot di baseline.
L'esecuzione è **sempre manuale**: nessun runner automatico, nessun ORM.

---

## Struttura

```
database/
├── migrations/          <- DDL versionato, eseguire in ordine crescente
│   ├── 001_create_users.sql
│   ├── 002_create_products.sql
│   ├── 003_create_purchases.sql
│   ├── 004_create_bookings.sql
│   ├── 005_indexes_and_constraints.sql
│   └── 006_create_rate_limit_attempts.sql
├── seeds/               <- dati di test (dev-only, non eseguire in produzione)
│   └── 001_dev_seed.sql
├── baseline/            <- snapshot pre-migration (solo per confronto)
│   └── README.md
├── DIVERGENZE.md        <- divergenze rilevate tra DDL e DB locale
└── README.md            <- questo file
```

---

## Ordine di esecuzione migration

Le migration vanno eseguite **rigorosamente in ordine numerico crescente**:

1. `001_create_users.sql`
2. `002_create_products.sql`
3. `003_create_purchases.sql` (dipende da `users` e `products` per le FK)
4. `004_create_bookings.sql` (dipende da `users` per la FK)
5. `005_indexes_and_constraints.sql` (aggiunge indici sulle tabelle create sopra)
6. `006_create_rate_limit_attempts.sql` (tabella rate limiting — MOD5)

Dopo le migration, applicare il seed di sviluppo (opzionale, solo in locale):

7. `seeds/001_dev_seed.sql`

---

## Manutenzione tabella `rate_limit_attempts`

La tabella cresce con i tentativi. Pulizia manuale periodica (consigliato: mensile o quando supera 100k righe):

```sql
DELETE FROM rate_limit_attempts WHERE attempted_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
```

---

## Procedura via phpMyAdmin

1. Aprire phpMyAdmin (`http://localhost/phpmyadmin`)
2. Selezionare (o creare) il database `mentoring_platform`
3. Fare clic su **Importa** nella barra in alto
4. Selezionare il file SQL da importare
5. Lasciare le impostazioni di default (charset: utf8mb4, formato: SQL)
6. Fare clic su **Esegui**
7. Ripetere per ogni file nell'ordine indicato sopra

---

## Procedura via MySQL CLI

```bash
mysql -u <user> -p <DB_NAME> < database/migrations/001_create_users.sql
mysql -u <user> -p <DB_NAME> < database/migrations/002_create_products.sql
mysql -u <user> -p <DB_NAME> < database/migrations/003_create_purchases.sql
mysql -u <user> -p <DB_NAME> < database/migrations/004_create_bookings.sql
mysql -u <user> -p <DB_NAME> < database/migrations/005_indexes_and_constraints.sql

# Seed dev (opzionale)
mysql -u <user> -p <DB_NAME> < database/seeds/001_dev_seed.sql
```

Sostituire `<user>` con l'utente MySQL (es. `root`) e `<DB_NAME>` con il nome del database (es. `mentoring_platform`).

---

## Reset completo per ambiente di sviluppo

Da eseguire quando si vuole ripartire da zero (distrugge tutti i dati locali):

```sql
DROP DATABASE IF EXISTS `mentoring_platform`;
CREATE DATABASE `mentoring_platform`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE `mentoring_platform`;
```

Poi applicare le migration e il seed nell'ordine sopra indicato.

---

## Aggiunta di una nuova migration

Convenzione di naming: `NNN_descrizione_breve.sql` con `NNN` zero-padded a 3 cifre.

Esempi:
- `006_add_avatar_to_users.sql`
- `007_create_payments_table.sql`

Regole:
- Ogni migration è **additiva**: aggiunge colonne, tabelle, indici. Non contiene `DROP TABLE` o `DROP COLUMN` senza un percorso di rollback documentato nello stesso file (come commento).
- Usare `CREATE TABLE IF NOT EXISTS`, `ADD COLUMN IF NOT EXISTS` (MariaDB 10.3+) o controllare prima con `SHOW COLUMNS`.
- Documentare in testa al file: scopo, data, MOD di riferimento.
- Le migration vanno aggiunte anche al proprio `database/README.md` nell'elenco ordinato.

---

## Nota su DB pre-esistente con dati

Le migration `CREATE TABLE IF NOT EXISTS` saltano la creazione se la tabella esiste già, ma **non aggiungono** FK e indici mancanti su una tabella esistente. Per applicare FK e indici a un DB pre-esistente (con dati reali) è necessario:

1. Verificare prima che non esistano record orfani (`SELECT ... WHERE user_id NOT IN (SELECT id FROM users)`)
2. Aggiungere manualmente i CONSTRAINT con `ALTER TABLE ... ADD CONSTRAINT ...`
3. Aggiungere manualmente gli indici con `CREATE INDEX ...`

Questo percorso sarà oggetto di un eventuale MOD2.1 se il DB di produzione ne avrà bisogno.

---

## Timezone

L'applicazione opererà in `Europe/Rome` (pianificato in MOD9). Le colonne `TIMESTAMP` e `DATETIME` si comportano diversamente rispetto al timezone:

- **`TIMESTAMP`**: MySQL converte automaticamente al/dal UTC in base al `time_zone` del server. Al momento il server XAMPP usa il timezone di default del SO.
- **`DATETIME`**: nessuna conversione — memorizza esattamente il valore inserito.

Le colonne attuali usano:
- `created_at`, `updated_at` → `TIMESTAMP` (scelta di questo DDL per sfruttare `DEFAULT CURRENT_TIMESTAMP` e `ON UPDATE`)
- `scheduled_date` → `DATE` (nessun componente ora, nessun problema di timezone)
- `scheduled_time` → `TIME` (componente ora locale, nessuna conversione)

In MOD9 verrà impostato `date_default_timezone_set('Europe/Rome')` nel PHP e verificato il `time_zone` di MySQL.
