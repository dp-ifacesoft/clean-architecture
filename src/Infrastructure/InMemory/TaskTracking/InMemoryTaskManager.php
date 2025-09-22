<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Entities\Task;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;

final class InMemoryTaskManager implements TaskManagerInterface
{
    public function __construct(private readonly TaskRepositoryInterface $taskRepository) {}

    public function save(Task $task): void
    {
        $this->taskRepository->save($task);
    }
}
