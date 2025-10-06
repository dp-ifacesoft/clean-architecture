<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\Rate;
use App\Domain\Billing\RateCollection;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface RateRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?Rate;

    /**
     * Возвращает все Rates.
     * Только операции чтения (query).
     */
    public function findAll(): RateCollection;
}
