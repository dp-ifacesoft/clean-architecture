<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use App\Domain\IdentityAccess\Performer;
use App\Domain\IdentityAccess\PerformerCollection;

final class InMemoryPerformerRepository implements PerformerRepositoryInterface
{
    /** @var array<string, Performer> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?Performer
    {
        return $this->items[$id] ?? null;
    }

    public function save(Performer $performer): void
    {
        $this->items[$performer->id->value] = $performer;
    }

    public function findAll(): PerformerCollection
    {
        return new PerformerCollection(array_values($this->items));
    }
}
