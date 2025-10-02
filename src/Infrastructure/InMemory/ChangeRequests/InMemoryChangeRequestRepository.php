<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;

final class InMemoryChangeRequestRepository implements ChangeRequestRepositoryInterface
{
    /** @var array<string, ChangeRequest> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(ChangeRequestId $id): ?ChangeRequest
    {
        return $this->items[$id->value] ?? null;
    }

    public function save(ChangeRequest $changeRequest): void
    {
        $this->items[$changeRequest->id->value] = $changeRequest;
    }
}
