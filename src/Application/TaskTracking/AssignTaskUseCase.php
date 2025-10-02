<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\IdentityAccess\RoleAssignmentId;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use RuntimeException;

final class AssignTaskUseCase
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly TaskManagerInterface $taskManager,
    ) {}

    public function execute(AssignTaskRequest $request): void
    {
        $task = $this->taskRepository->getById($request->taskId);
        if (null === $task) {
            throw new RuntimeException('Task not found');
        }
        $roleAssignmentId = $request->roleAssignmentId ? new RoleAssignmentId($request->roleAssignmentId) : null;
        $assignedTask = $task->assignTo($roleAssignmentId);
        $this->taskManager->save($assignedTask);
    }
}
