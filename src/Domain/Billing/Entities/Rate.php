<?php

declare(strict_types=1);

namespace App\Domain\Billing\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\DateRange;
use DateTimeImmutable;
use InvalidArgumentException;

final class Rate extends AggregateRoot
{
    public readonly string $roleId;
    public readonly string $crId;
    public int $amountCentsPerHour;
    public string $currency;
    public readonly DateRange $period;

    public function __construct(
        string $id,
        string $roleId,
        string $crId,
        int $amountCentsPerHour,
        string $currency,
        DateRange $period
    ) {
        parent::__construct($id);
        $this->roleId = self::assertRoleId($roleId);
        $this->crId = self::assertCrId($crId);
        $this->changeAmount($amountCentsPerHour, $currency);
        $this->period = $period;
    }

    public function changeAmount(int $amountCentsPerHour, string $currency): void
    {
        if ($amountCentsPerHour <= 0) {
            throw new InvalidArgumentException('Rate must be positive');
        }
        $currency = strtoupper(trim($currency));
        if ('' === $currency) {
            throw new InvalidArgumentException('Currency is required');
        }
        $this->amountCentsPerHour = $amountCentsPerHour;
        $this->currency = $currency;
    }

    public function isActiveOn(DateTimeImmutable $date): bool
    {
        return $this->period->contains($date);
    }

    private static function assertRoleId(string $roleId): string
    {
        $roleId = trim($roleId);
        if ('' === $roleId) {
            throw new InvalidArgumentException('Role ID is required');
        }

        return $roleId;
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ('' === $crId) {
            throw new InvalidArgumentException('CR ID is required');
        }

        return $crId;
    }
}
