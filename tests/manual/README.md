Test manuali standalone eseguibili via CLI. Non sostituiscono PHPUnit, servono come smoke check rapido sui componenti core.

Per eseguire:
```bash
php tests/manual/<nome>.php
```

Codice di uscita 0 = tutto OK, 1 = almeno un fallimento.

## Test disponibili

| File | Cosa testa |
|------|------------|
| `validator_test.php` | Tutte le regole di `App\Validator` |
