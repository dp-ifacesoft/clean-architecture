<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use InvalidArgumentException;

/**
 * Value Object для заголовка Change Request.
 * Гарантирует, что заголовок не пустой и обрезает пробелы.
 */
final readonly class ChangeRequestName
{
    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('CR name cannot be empty');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
