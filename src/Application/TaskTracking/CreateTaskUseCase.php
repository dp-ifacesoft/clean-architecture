<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\TaskEntity;

final class CreateTaskUseCase
{
    public function __construct(
        private readonly TaskFactoryInterface $taskFactory,
        private readonly TaskManagerInterface $taskManager,
    ) {}

    public function execute(CreateTaskRequest $request): TaskEntity
    {
        $task = TaskEntity::create(factory: $this->taskFactory, crId: $request->crId, title: $request->title, roleAssignmentId: $request->roleAssignmentId);
        $task->save(manager: $this->taskManager);

        return $task;
    }
}
