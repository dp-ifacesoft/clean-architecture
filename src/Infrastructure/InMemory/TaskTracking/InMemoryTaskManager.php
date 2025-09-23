<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\TaskEntity;

final class InMemoryTaskManager implements TaskManagerInterface
{
    public function __construct(private readonly TaskRepositoryInterface $taskRepository) {}

    public function save(TaskEntity $task): void
    {
        $this->taskRepository->save($task);
    }
}
