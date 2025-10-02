<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\IdentityAccess\RoleAssignmentId;
use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\TaskTitle;

final class CreateTaskUseCase
{
    public function __construct(
        private readonly TaskFactoryInterface $taskFactory,
        private readonly TaskManagerInterface $taskManager,
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Создает задачу через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными задачи, вернется доменная сущность задачи.
     */
    public function execute(CreateTaskRequest $request): Task
    {
        $id = new TaskId($this->taskRepository->nextId());
        $crId = new ChangeRequestId($request->crId);
        $title = new TaskTitle($request->title);
        $roleAssignmentId = $request->roleAssignmentId ? new RoleAssignmentId($request->roleAssignmentId) : null;

        $task = $this->taskFactory->create(
            id: $id,
            crId: $crId,
            title: $title,
            roleAssignmentId: $roleAssignmentId,
        );
        $this->taskManager->save($task);

        return $task;
    }
}
