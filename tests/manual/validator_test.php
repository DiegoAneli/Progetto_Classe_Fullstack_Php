<?php
declare(strict_types=1);

require_once __DIR__ . '/../../bootstrap.php';

use App\Validator;

$tests  = 0;
$failed = 0;

function check(string $label, bool $condition): void
{
    global $tests, $failed;
    $tests++;
    if (!$condition) {
        $failed++;
        echo "FAIL: $label\n";
    } else {
        echo "PASS: $label\n";
    }
}

// Required
check('required: campo assente fallisce',
    Validator::make([], ['name' => 'required'])->fails());
check('required: campo presente passa',
    Validator::make(['name' => 'Diego'], ['name' => 'required'])->passes());
check('required: stringa vuota fallisce',
    Validator::make(['name' => ''], ['name' => 'required'])->fails());

// Email
check('email: formato valido',
    Validator::make(['e' => 'a@b.it'], ['e' => 'email'])->passes());
check('email: formato invalido',
    Validator::make(['e' => 'invalida'], ['e' => 'email'])->fails());
check('email: sola @ fallisce',
    Validator::make(['e' => 'foo@'], ['e' => 'email'])->fails());

// Min/Max stringa
check('min stringa: 3 char con min:5 fallisce',
    Validator::make(['n' => 'abc'], ['n' => 'min:5'])->fails());
check('min stringa: 5 char con min:5 passa',
    Validator::make(['n' => 'abcde'], ['n' => 'min:5'])->passes());
check('max stringa: 10 char con max:5 fallisce',
    Validator::make(['n' => 'abcdefghij'], ['n' => 'max:5'])->fails());
check('max stringa: 5 char con max:5 passa',
    Validator::make(['n' => 'abcde'], ['n' => 'max:5'])->passes());

// In
check('in: valore fuori lista fallisce',
    Validator::make(['r' => 'guest'], ['r' => 'in:client,admin'])->fails());
check('in: valore in lista passa',
    Validator::make(['r' => 'admin'], ['r' => 'in:client,admin'])->passes());

// Same
check('same: valori uguali passa',
    Validator::make(['p' => 'secret', 'pc' => 'secret'], ['pc' => 'same:p'])->passes());
check('same: valori diversi fallisce',
    Validator::make(['p' => 'secret', 'pc' => 'other'], ['pc' => 'same:p'])->fails());

// Date
check('date: formato Y-m-d valido',
    Validator::make(['d' => '2026-06-25'], ['d' => 'date'])->passes());
check('date: formato dd/mm/yyyy invalido',
    Validator::make(['d' => '25/06/2026'], ['d' => 'date'])->fails());
check('date: data impossibile fallisce',
    Validator::make(['d' => '2026-13-01'], ['d' => 'date'])->fails());

// Time
check('time: HH:MM valido',
    Validator::make(['t' => '14:30'], ['t' => 'time'])->passes());
check('time: 00:00 valido',
    Validator::make(['t' => '00:00'], ['t' => 'time'])->passes());
check('time: 25:00 invalido',
    Validator::make(['t' => '25:00'], ['t' => 'time'])->fails());
check('time: testo invalido',
    Validator::make(['t' => 'ora'], ['t' => 'time'])->fails());

// Combo required|email|max
check('combo required|email|max: email valida passa',
    Validator::make(['e' => 'a@b.it'], ['e' => 'required|email|max:190'])->passes());
check('combo required|email|max: vuoto fallisce',
    Validator::make([], ['e' => 'required|email|max:190'])->fails());
check('combo required|email|max: errori non vuoti',
    Validator::make([], ['e' => 'required|email'])->errors() !== []);

// Campo opzionale vuoto non genera errori di formato
check('opzionale vuoto non triggera email',
    Validator::make(['e' => ''], ['e' => 'email|max:190'])->passes());
check('opzionale assente non triggera min',
    Validator::make([], ['n' => 'string|min:2'])->passes());

// Short-circuit: required+assente → solo 1 errore (not email error too)
$v = Validator::make([], ['e' => 'required|email']);
check('short-circuit: required+assente → solo errore required',
    count($v->errors()['e'] ?? []) === 1);

// first() / has()
$v = Validator::make([], ['name' => 'required']);
check('first(): ritorna primo errore',
    $v->first('name') !== null);
check('has(): true su campo con errore',
    $v->has('name') === true);
check('has(): false su campo senza errore',
    $v->has('email') === false);

// Messaggi custom
$v = Validator::make(
    [],
    ['email' => 'required'],
    ['email.required' => "L'email è indispensabile."]
);
check('messaggio custom applicato',
    $v->first('email') === "L'email è indispensabile.");

// Numeric
check('numeric: intero valido',
    Validator::make(['p' => '9.99'], ['p' => 'numeric'])->passes());
check('numeric: testo fallisce',
    Validator::make(['p' => 'ciao'], ['p' => 'numeric'])->fails());

echo "\n=== $tests test eseguiti, $failed falliti ===\n";
exit($failed > 0 ? 1 : 0);
