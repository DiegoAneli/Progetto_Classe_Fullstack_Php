<?php
declare(strict_types=1);

namespace App;

class Db
{
    private static ?\PDO $instance = null;

    private function __construct() {}

    public static function connect(): \PDO
    {
        if (self::$instance === null) {
            $dsn     = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new \PDO($dsn, DB_USER, DB_PASS, $options);
                // Allinea il timezone della sessione DB a Europe/Rome (CET/CEST gestito a livello applicativo).
                // Per DST automatico avanzato, valutare il caricamento delle tz tables MySQL in un MOD futuro.
                self::$instance->exec("SET time_zone = '+01:00'");
            } catch (\PDOException $e) {
                throw $e;
            }
        }
        return self::$instance;
    }
}
