<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use App\Domain\IdentityAccess\PerformerEntity;

final class InMemoryPerformerRepository implements PerformerRepositoryInterface
{
    /** @var array<string, PerformerEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?PerformerEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(PerformerEntity $performer): void
    {
        $this->items[$performer->id()] = $performer;
    }
}
