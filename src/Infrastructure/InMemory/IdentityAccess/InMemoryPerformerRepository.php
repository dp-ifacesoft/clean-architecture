<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use App\Domain\IdentityAccess\Performer;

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
}
