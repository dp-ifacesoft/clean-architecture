<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\RateEntity;
use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\Common\ValueObject\DateRange;

interface RateFactoryInterface extends FactoryInterface
{
    public function create(string $roleId, string $crId, int $amountCentsPerHour, string $currency, DateRange $period): RateEntity;
}
