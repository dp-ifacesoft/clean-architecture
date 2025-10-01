<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\DateRange;
use App\Domain\IdentityAccess\RoleId;
use DateTimeImmutable;
use InvalidArgumentException;

final readonly class Rate extends AggregateRoot
{
    public RoleId $roleId;
    public ChangeRequestId $crId;
    public int $amountCentsPerHour;
    public string $currency;
    public DateRange $period;
    public bool $active;

    public function __construct(
        RateId $id,
        RoleId $roleId,
        ChangeRequestId $crId,
        int $amountCentsPerHour,
        string $currency,
        DateRange $period,
        bool $active = true
    ) {
        parent::__construct($id);
        $this->roleId = $roleId;
        $this->crId = $crId;
        $this->changeAmount($amountCentsPerHour, $currency);
        $this->period = $period;
        $this->active = $active;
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
        return $this->active && $this->period->contains($date);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }
}
