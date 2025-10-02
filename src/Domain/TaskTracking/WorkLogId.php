<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

final readonly class WorkLogId extends Identifier
{
    protected function validate(string $value): void
    {
        if ('' === trim($value)) {
            throw new InvalidArgumentException('WorkLog ID cannot be empty');
        }
    }
}
