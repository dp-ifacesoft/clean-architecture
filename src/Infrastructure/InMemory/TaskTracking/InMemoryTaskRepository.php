<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Entities\Task;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;

final class InMemoryTaskRepository implements TaskRepositoryInterface
{
    /** @var array<string, Task> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?Task
    {
        return $this->items[$id] ?? null;
    }

    public function save(Task $task): void
    {
        $this->items[$task->id()] = $task;
    }
}
