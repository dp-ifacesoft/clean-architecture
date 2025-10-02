<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

/**
 * Value Object для описания выполненной работы.
 * Обрезает пробелы, но допускает пустые значения.
 */
final readonly class WorkLogDescription
{
    public string $value;

    public function __construct(string $value)
    {
        $this->value = trim($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
