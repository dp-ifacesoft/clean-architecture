<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

/**
 * Идентификатор клиента.
 * Обеспечивает валидацию и иммутабельность идентификаторов клиентов.
 */
final readonly class ClientId extends Identifier
{
    protected function validate(string $value): void
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Client ID cannot be empty');
        }

        if (!str_starts_with($value, 'client_')) {
            throw new InvalidArgumentException('Client ID must start with "client_"');
        }
    }
}
