<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\RateEntity;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface RateRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?RateEntity;
}
