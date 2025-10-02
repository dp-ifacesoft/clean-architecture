<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

final readonly class TaskId extends Identifier
{
    protected function validate(string $value): void
    {
        if ('' === trim($value)) {
            throw new InvalidArgumentException('Task ID cannot be empty');
        }
    }
}
