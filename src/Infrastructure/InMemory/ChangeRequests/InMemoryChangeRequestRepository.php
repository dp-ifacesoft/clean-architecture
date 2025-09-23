<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;

final class InMemoryChangeRequestRepository implements ChangeRequestRepositoryInterface
{
    /** @var array<string, ChangeRequestEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?ChangeRequestEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(ChangeRequestEntity $changeRequest): void
    {
        $this->items[$changeRequest->id()] = $changeRequest;
    }
}
