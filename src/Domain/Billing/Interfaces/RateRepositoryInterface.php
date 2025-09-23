<?php

declare(strict_types=1);

namespace App\Domain\Billing\Interfaces;

use App\Domain\Billing\RateEntity;

interface RateRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?RateEntity;

    public function save(RateEntity $rate): void;
}
