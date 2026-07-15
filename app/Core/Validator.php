<?php

namespace App\Core;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = $this->data[$field] ?? '';

        if (is_array($value)) {
            if (empty($value)) {
                $this->errors[$field][] = "{$label} wajib diisi.";
            }
        } elseif (empty($value) || trim($value) === '') {
            $this->errors[$field][] = "{$label} wajib diisi.";
        }
        return $this;
    }

    public function email(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = "{$label} harus berupa email yang valid.";
        }
        return $this;
    }

    public function min(string $field, int $length, string $label = ''): self
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && strlen($this->data[$field]) < $length) {
            $this->errors[$field][] = "{$label} minimal {$length} karakter.";
        }
        return $this;
    }

    public function max(string $field, int $length, string $label = ''): self
    {
        $label = $label ?: $field;
        if (!empty($this->data[$field]) && strlen($this->data[$field]) > $length) {
            $this->errors[$field][] = "{$label} maksimal {$length} karakter.";
        }
        return $this;
    }

    public function matches(string $field, string $otherField, string $label = '', string $otherLabel = ''): self
    {
        $label = $label ?: $field;
        $otherLabel = $otherLabel ?: $otherField;
        if (($this->data[$field] ?? '') !== ($this->data[$otherField] ?? '')) {
            $this->errors[$field][] = "{$label} harus sama dengan {$otherLabel}.";
        }
        return $this;
    }

    public function unique(string $field, string $table, string $column, string $label = '', ?int $exceptId = null): self
    {
        $label = $label ?: $field;
        $db = Database::getInstance();

        $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
        $params = [$this->data[$field] ?? ''];

        if ($exceptId !== null) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }

        $result = $db->fetch($sql, $params);

        if ($result && $result['count'] > 0) {
            $this->errors[$field][] = "{$label} sudah digunakan.";
        }
        return $this;
    }

    public function password(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $password = $this->data[$field] ?? '';

        if (strlen($password) < 8) {
            $this->errors[$field][] = "{$label} minimal 8 karakter.";
        }
        if (!preg_match('/[a-z]/', $password)) {
            $this->errors[$field][] = "{$label} harus mengandung huruf kecil.";
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $this->errors[$field][] = "{$label} harus mengandung huruf besar.";
        }
        if (!preg_match('/[0-9]/', $password)) {
            $this->errors[$field][] = "{$label} harus mengandung angka.";
        }
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $this->errors[$field][] = "{$label} harus mengandung simbol.";
        }

        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function inArray(string $field, array $allowed, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !in_array($value, $allowed)) {
            $this->errors[$field][] = "{$label} tidak valid.";
        }
        return $this;
    }

    public function numeric(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        $value = $this->data[$field] ?? '';
        if (!empty($value) && !is_numeric($value)) {
            $this->errors[$field][] = "{$label} harus berupa angka.";
        }
        return $this;
    }

    public function firstError(?string $field = null): ?string
    {
        if ($field) {
            return $this->errors[$field][0] ?? null;
        }

        foreach ($this->errors as $fieldErrors) {
            if (!empty($fieldErrors)) {
                return $fieldErrors[0];
            }
        }

        return null;
    }
}
