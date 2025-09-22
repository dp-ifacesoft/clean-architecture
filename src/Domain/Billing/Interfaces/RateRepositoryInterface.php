<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\Entities\Rate;

interface RateRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?Rate;

    public function save(Rate $rate): void;
}
