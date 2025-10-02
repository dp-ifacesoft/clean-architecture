<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use InvalidArgumentException;

/**
 * Value Object для валюты.
 * Гарантирует, что валюта указана и преобразует в верхний регистр.
 */
final readonly class Currency
{
    public string $value;

    public function __construct(string $value)
    {
        $value = strtoupper(trim($value));
        if ('' === $value) {
            throw new InvalidArgumentException('Currency is required');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
