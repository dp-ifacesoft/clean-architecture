<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\TaskEntity;

final class InMemoryTaskRepository implements TaskRepositoryInterface
{
    /** @var array<string, TaskEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?TaskEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(TaskEntity $task): void
    {
        $this->items[$task->id()] = $task;
    }
}
