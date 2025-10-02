<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\TaskTitle;
use RuntimeException;

final class RenameTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly TaskManagerInterface $taskManager,
    ) {}

    public function execute(RenameTaskRequest $request): void
    {
        $task = $this->taskRepository->getById($request->taskId);
        if (null === $task) {
            throw new RuntimeException('Task not found');
        }
        $title = new TaskTitle($request->title);
        $renamedTask = $task->rename($title);
        $this->taskManager->save($renamedTask);
    }
}
