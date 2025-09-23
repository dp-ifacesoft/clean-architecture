<?php

declare(strict_types=1);

namespace App\Tests\Domain\Billing;

use App\Domain\Billing\RateEntity;
use App\Domain\Common\ValueObject\DateRange;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class RateTest extends TestCase
{
    public function testCreateRate(): void
    {
        $rate = new RateEntity('r1', 'role1', 'cr1', 10000, 'usd', $this->period());
        $this->assertSame('r1', $rate->id());
        $this->assertSame('role1', $rate->roleId);
        $this->assertSame('cr1', $rate->crId);
        $this->assertSame(10000, $rate->amountCentsPerHour);
        $this->assertSame('USD', $rate->currency);
        $this->assertTrue($rate->isActiveOn(new DateTimeImmutable('2024-06-01')));
        $this->assertFalse($rate->isActiveOn(new DateTimeImmutable('2025-01-01')));
    }

    public function testInvalidArguments(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new RateEntity('r1', '', 'cr1', 10000, 'USD', $this->period());
    }

    public function testNegativeAmountThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new RateEntity('r1', 'role1', 'cr1', 0, 'USD', $this->period());
    }

    public function testEmptyCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new RateEntity('r1', 'role1', 'cr1', 100, '   ', $this->period());
    }

    private function period(): DateRange
    {
        return new DateRange(new DateTimeImmutable('2024-01-01'), new DateTimeImmutable('2024-12-31'));
    }
}
