<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

final readonly class RateId extends Identifier
{
    protected function validate(string $value): void
    {
        if ('' === trim($value)) {
            throw new InvalidArgumentException('Rate ID cannot be empty');
        }
    }
}
