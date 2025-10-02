<?php

declare(strict_types=1);

namespace App\Tests\Domain\Billing;

use App\Domain\Billing\Currency;
use App\Domain\Billing\Rate;
use App\Domain\Billing\RateId;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\ValueObject\DateRange;
use App\Domain\IdentityAccess\RoleId;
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
        $rateId = new RateId('rate_test-id');
        $roleId = new RoleId('role_test-id');
        $crId = new ChangeRequestId('cr_test-id');
        $rate = new Rate(
            id: $rateId,
            roleId: $roleId,
            crId: $crId,
            amountCentsPerHour: 10000,
            currency: new Currency('usd'),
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
        $rateId = new RateId('rate_test-id');
        $roleId = new RoleId('role_test-id');
        $crId = new ChangeRequestId('cr_test-id');
        $rate = new Rate(
            id: $rateId,
            roleId: $roleId,
            crId: $crId,
            amountCentsPerHour: 10000,
            currency: new Currency('USD'),
            period: $this->period()
        );
        $rate->changeAmount(0, new Currency('USD'));
    }

    public function testEmptyCurrencyThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $rateId = new RateId('rate_test-id');
        $roleId = new RoleId('role_test-id');
        $crId = new ChangeRequestId('cr_test-id');
        new Rate(
            id: $rateId,
            roleId: $roleId,
            crId: $crId,
            amountCentsPerHour: 100,
            currency: new Currency('   '),
            period: $this->period()
        );
    }

    private function period(): DateRange
    {
        return new DateRange(new DateTimeImmutable('2024-01-01'), new DateTimeImmutable('2024-12-31'));
    }
}
