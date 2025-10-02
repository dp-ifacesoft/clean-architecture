<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use InvalidArgumentException;

/**
 * Value Object для заголовка задачи.
 * Гарантирует, что заголовок не пустой и обрезает пробелы.
 */
final readonly class TaskTitle
{
    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Task title cannot be empty');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
