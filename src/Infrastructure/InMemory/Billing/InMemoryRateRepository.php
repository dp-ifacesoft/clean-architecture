<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\Billing;

use App\Domain\Billing\Interfaces\RateRepositoryInterface;
use App\Domain\Billing\RateEntity;

final class InMemoryRateRepository implements RateRepositoryInterface
{
    /** @var array<string, RateEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?RateEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(RateEntity $rate): void
    {
        $this->items[$rate->id()] = $rate;
    }
}
