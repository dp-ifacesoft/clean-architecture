<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

final readonly class RoleAssignmentId extends Identifier
{
    protected function validate(string $value): void
    {
        if ('' === trim($value)) {
            throw new InvalidArgumentException('RoleAssignment ID cannot be empty');
        }
    }
}
