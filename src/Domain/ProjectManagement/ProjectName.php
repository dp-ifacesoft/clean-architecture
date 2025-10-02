<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use InvalidArgumentException;

/**
 * Value Object для названия проекта.
 * Гарантирует, что название не пустое и обрезает пробелы.
 */
final readonly class ProjectName
{
    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Project name cannot be empty');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
