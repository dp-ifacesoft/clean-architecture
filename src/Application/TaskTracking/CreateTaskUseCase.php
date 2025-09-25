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

    /**
     * Создает задачу через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными задачи, вернется доменная сущность задачи.
     */
    public function execute(CreateTaskRequest $request): TaskEntity
    {
        $task = $this->taskFactory->create(
            crId: $request->crId,
            title: $request->title,
            roleAssignmentId: $request->roleAssignmentId,
        );
        $task->save(manager: $this->taskManager);

        return $task;
    }
}
