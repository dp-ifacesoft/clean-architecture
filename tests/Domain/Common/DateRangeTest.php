<?php

declare(strict_types=1);

namespace App\Tests\Domain\Common;

use App\Domain\Common\ValueObject\DateRange;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class DateRangeTest extends TestCase
{
    public function testCreateValidRange(): void
    {
        $start = new DateTimeImmutable('2024-01-01');
        $end = new DateTimeImmutable('2024-01-31');
        $range = new DateRange($start, $end);
        $this->assertTrue($range->contains(new DateTimeImmutable('2024-01-15')));
        $this->assertTrue($range->contains($start));
        $this->assertTrue($range->contains($end));
        $this->assertFalse($range->contains(new DateTimeImmutable('2023-12-31')));
    }

    public function testEndBeforeStartThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new DateRange(new DateTimeImmutable('2024-02-01'), new DateTimeImmutable('2024-01-01'));
    }
}
