<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use InvalidArgumentException;

/**
 * Value Object для названия роли.
 * Гарантирует, что название не пустое и обрезает пробелы.
 */
final readonly class RoleName
{
    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Role name cannot be empty');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
