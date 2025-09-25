<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\RateEntity;
use App\Domain\Common\Interfaces\ManagerInterface;

interface RateManagerInterface extends ManagerInterface
{
    public function save(RateEntity $rate): void;
}
