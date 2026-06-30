<?php
declare(strict_types=1);

/**
 * Restituisce markup Bootstrap per errore di campo, oppure stringa vuota.
 *
 * @param \App\Validator|array $errors Istanza Validator o array di errori
 * @param string               $field  Nome campo
 */
function field_error(\App\Validator|array $errors, string $field): string
{
    if ($errors instanceof \App\Validator) {
        $message = $errors->first($field);
    } else {
        $message = $errors[$field][0] ?? null;
    }
    if ($message === null) {
        return '';
    }
    return '<div class="invalid-feedback">'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</div>';
}

/**
 * Restituisce 'is-invalid' se il campo ha errori (da aggiungere alla classe CSS dell'input).
 *
 * @param \App\Validator|array $errors
 */
function field_invalid_class(\App\Validator|array $errors, string $field): string
{
    if ($errors instanceof \App\Validator) {
        return $errors->has($field) ? 'is-invalid' : '';
    }
    return isset($errors[$field]) ? 'is-invalid' : '';
}

/**
 * Restituisce il valore "vecchio" del campo per ripopolare il form dopo errore.
 * Mai restituisce campi sensibili (password, token CSRF, ecc.).
 * Aggiungere qui eventuali campi sensibili futuri (es. tax_id, iban).
 */
function old(string $field, string $default = ''): string
{
    static $sensitive = ['password', 'password_confirm', 'current_password', '_csrf'];
    if (in_array($field, $sensitive, true)) {
        return '';
    }
    $value = $_POST[$field] ?? $default;
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
