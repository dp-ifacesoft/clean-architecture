<?php

declare(strict_types=1);

namespace App\Domain\Common\ValueObject;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class DateRange
{
    public function __construct(
        public DateTimeImmutable $start,
        public DateTimeImmutable $end,
    )
    {
        if ($end < $start) {
            throw new InvalidArgumentException('End date must not be earlier than start date');
        }
    }

    public function contains(DateTimeImmutable $date): bool
    {
        return $date >= $this->start && $date <= $this->end;
    }
}
