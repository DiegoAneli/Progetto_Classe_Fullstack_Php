<?php
declare(strict_types=1);

namespace App;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors          = [];
    private array $customMessages  = [];
    private bool  $validated       = false;

    private function __construct(array $data, array $rules, array $messages = [])
    {
        $this->data           = $data;
        $this->rules          = $rules;
        $this->customMessages = $messages;
    }

    public static function make(array $data, array $rules, array $messages = []): self
    {
        return new self($data, $rules, $messages);
    }

    public function validate(): bool
    {
        $this->errors    = [];
        $this->validated = true;
        foreach ($this->rules as $field => $ruleString) {
            foreach (explode('|', $ruleString) as $rule) {
                $this->applyRule($field, $rule);
            }
        }
        return empty($this->errors);
    }

    public function fails(): bool
    {
        if (!$this->validated) {
            $this->validate();
        }
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        if (!$this->validated) {
            $this->validate();
        }
        return empty($this->errors);
    }

    public function errors(): array
    {
        if (!$this->validated) {
            $this->validate();
        }
        return $this->errors;
    }

    public function first(string $field): ?string
    {
        if (!$this->validated) {
            $this->validate();
        }
        return $this->errors[$field][0] ?? null;
    }

    public function has(string $field): bool
    {
        if (!$this->validated) {
            $this->validate();
        }
        return isset($this->errors[$field]);
    }

    private function addError(string $field, string $rule, string $default, array $replacements = []): void
    {
        $key     = $field . '.' . $rule;
        $message = $this->customMessages[$key] ?? $default;
        foreach ($replacements as $placeholder => $value) {
            $message = str_replace(':' . $placeholder, (string) $value, $message);
        }
        $this->errors[$field][] = $message;
    }

    private function applyRule(string $field, string $rule): void
    {
        // Short-circuit: campo assente + required già in errore → salta regole successive
        if (isset($this->errors[$field])
            && $this->isRequired($field)
            && !$this->isPresent($field)
        ) {
            return;
        }

        [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

        // Regole non-required si saltano se il campo è assente e non obbligatorio
        if ($name !== 'required' && !$this->isPresent($field) && !$this->isRequired($field)) {
            return;
        }

        $method = 'rule' . ucfirst($name);
        if (!method_exists($this, $method)) {
            throw new \InvalidArgumentException("Regola sconosciuta: $name");
        }
        $this->$method($field, $this->data[$field] ?? null, $param);
    }

    private function isPresent(string $field): bool
    {
        $v = $this->data[$field] ?? null;
        return $v !== null && $v !== '' && !(is_array($v) && empty($v));
    }

    private function isRequired(string $field): bool
    {
        return in_array('required', explode('|', $this->rules[$field] ?? ''), true);
    }

    // ─── REGOLE ──────────────────────────────────────────────────────────────

    private function ruleRequired(string $field, mixed $value, mixed $param): void
    {
        if (!$this->isPresent($field)) {
            $this->addError($field, 'required', 'Il campo :field è obbligatorio.', ['field' => $field]);
        }
    }

    private function ruleString(string $field, mixed $value, mixed $param): void
    {
        if (!is_string($value)) {
            $this->addError($field, 'string', 'Il campo :field deve essere una stringa.', ['field' => $field]);
        }
    }

    private function ruleEmail(string $field, mixed $value, mixed $param): void
    {
        if (!is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->addError($field, 'email', 'Il campo :field non è un indirizzo email valido.', ['field' => $field]);
        }
    }

    private function ruleInteger(string $field, mixed $value, mixed $param): void
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            $this->addError($field, 'integer', 'Il campo :field deve essere un numero intero.', ['field' => $field]);
        }
    }

    private function ruleNumeric(string $field, mixed $value, mixed $param): void
    {
        if (!is_numeric($value)) {
            $this->addError($field, 'numeric', 'Il campo :field deve essere numerico.', ['field' => $field]);
        }
    }

    private function ruleMin(string $field, mixed $value, mixed $param): void
    {
        $min = (int) $param;
        if (is_string($value) && mb_strlen($value) < $min) {
            $this->addError($field, 'min', 'Il campo :field deve avere almeno :min caratteri.', ['field' => $field, 'min' => $min]);
        } elseif (is_numeric($value) && (float) $value < $min) {
            $this->addError($field, 'min', 'Il campo :field deve essere almeno :min.', ['field' => $field, 'min' => $min]);
        }
    }

    private function ruleMax(string $field, mixed $value, mixed $param): void
    {
        $max = (int) $param;
        if (is_string($value) && mb_strlen($value) > $max) {
            $this->addError($field, 'max', 'Il campo :field non può superare :max caratteri.', ['field' => $field, 'max' => $max]);
        } elseif (is_numeric($value) && (float) $value > $max) {
            $this->addError($field, 'max', 'Il campo :field non può superare :max.', ['field' => $field, 'max' => $max]);
        }
    }

    private function ruleIn(string $field, mixed $value, mixed $param): void
    {
        $allowed = explode(',', (string) $param);
        if (!in_array((string) $value, $allowed, true)) {
            $this->addError($field, 'in', 'Il campo :field deve essere uno tra: :values.', ['field' => $field, 'values' => implode(', ', $allowed)]);
        }
    }

    private function ruleDate(string $field, mixed $value, mixed $param): void
    {
        $d = \DateTime::createFromFormat('Y-m-d', (string) $value);
        if (!$d || $d->format('Y-m-d') !== $value) {
            $this->addError($field, 'date', 'Il campo :field deve essere una data valida (YYYY-MM-DD).', ['field' => $field]);
        }
    }

    private function ruleTime(string $field, mixed $value, mixed $param): void
    {
        if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)(:([0-5]\d))?$/', (string) $value)) {
            $this->addError($field, 'time', 'Il campo :field deve essere un orario valido (HH:MM).', ['field' => $field]);
        }
    }

    private function ruleSame(string $field, mixed $value, mixed $param): void
    {
        $other = $this->data[$param] ?? null;
        if ($value !== $other) {
            $this->addError($field, 'same', 'Il campo :field deve coincidere con :other.', ['field' => $field, 'other' => $param]);
        }
    }

    private function ruleRegex(string $field, mixed $value, mixed $param): void
    {
        if (!is_string($value) || !preg_match((string) $param, $value)) {
            $this->addError($field, 'regex', 'Il campo :field ha un formato non valido.', ['field' => $field]);
        }
    }
}
