<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use InvalidArgumentException;

/**
 * Value Object для имени клиента.
 * Гарантирует, что имя не пустое и обрезает пробелы.
 */
final readonly class ClientName
{
    public string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Client name cannot be empty');
        }
        $this->value = $value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
