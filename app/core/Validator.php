<?php
declare(strict_types=1);

namespace App\Core;

final class Validator
{
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if ($value === null || trim((string)$value) === '') {
            $this->errors[$field][] = $label . ' is required.';
        }
        return $this;
    }

    public function email(string $field, string $value): self
    {
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field][] = 'Enter a valid email address.';
        }
        return $this;
    }

    public function max(string $field, string $value, int $max, string $label): self
    {
        if (mb_strlen($value) > $max) {
            $this->errors[$field][] = $label . ' must be ' . $max . ' characters or fewer.';
        }
        return $this;
    }

    public function min(string $field, string $value, int $min, string $label): self
    {
        if (mb_strlen($value) < $min) {
            $this->errors[$field][] = $label . ' must be at least ' . $min . ' characters.';
        }
        return $this;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function first(): ?string
    {
        foreach ($this->errors as $messages) {
            return $messages[0] ?? null;
        }
        return null;
    }
}
