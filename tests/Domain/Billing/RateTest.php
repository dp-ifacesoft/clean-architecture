<?php

declare(strict_types=1);

namespace App\Tests\Domain\Billing;

use App\Domain\Billing\Rate;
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
        $rate = Rate::create(
            id: 'rate_test-id',
            roleId: 'role_test-id',
            crId: 'cr_test-id',
            amountCentsPerHour: 10000,
            currency: 'usd',
            period: $this->period()
        );
        $this->assertSame('rate_test-id', $rate->id->value);
        $this->assertSame('role_test-id', $rate->roleId->value);
        $this->assertSame('cr_test-id', $rate->crId->value);
        $this->assertSame(10000, $rate->amountCentsPerHour);
        $this->assertSame('USD', $rate->currency->value);
        $this->assertTrue($rate->isActiveOn(new DateTimeImmutable('2024-06-01')));
        $this->assertFalse($rate->isActiveOn(new DateTimeImmutable('2025-01-01')));
    }

    public function testNegativeAmountThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $rate = Rate::create(
            id: 'rate_test-id',
            roleId: 'role_test-id',
            crId: 'cr_test-id',
            amountCentsPerHour: 10000,
            currency: 'USD',
            period: $this->period()
        );
        $rate->changeAmount(0, 'USD');
    }

    public function testEmptyCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Rate::create(
            id: 'rate_test-id',
            roleId: 'role_test-id',
            crId: 'cr_test-id',
            amountCentsPerHour: 100,
            currency: '   ',
            period: $this->period()
        );
    }

    private function period(): DateRange
    {
        return new DateRange(new DateTimeImmutable('2024-01-01'), new DateTimeImmutable('2024-12-31'));
    }
}
