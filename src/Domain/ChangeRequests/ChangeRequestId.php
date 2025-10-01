<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

/**
 * Идентификатор запроса на изменение.
 * Обеспечивает валидацию и иммутабельность идентификаторов CR.
 */
final readonly class ChangeRequestId extends Identifier
{
    protected function validate(string $value): void
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Change Request ID cannot be empty');
        }

        if (!str_starts_with($value, 'cr_')) {
            throw new InvalidArgumentException('Change Request ID must start with "cr_"');
        }
    }
}
