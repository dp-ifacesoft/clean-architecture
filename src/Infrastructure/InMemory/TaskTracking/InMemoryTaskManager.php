<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Task;

final class InMemoryTaskManager implements TaskManagerInterface
{
    public function __construct(private readonly InMemoryTaskRepository $taskRepository)
    {
    }

    /**
     * Сохраняет задачу в хранилище InMemory через конкретный репозиторий.
     */
    public function save(Task $task): void
    {
        $this->taskRepository->save($task);
    }
}
