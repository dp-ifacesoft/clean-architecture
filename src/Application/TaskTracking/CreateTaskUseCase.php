<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\Task;

final readonly class CreateTaskUseCase
{
    public function __construct(
        private TaskFactoryInterface $taskFactory,
        private TaskManagerInterface $taskManager,
        private TaskRepositoryInterface $taskRepository,
    ) {}

    /**
     * Создает задачу через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными задачи, вернется доменная сущность задачи.
     */
    public function execute(CreateTaskRequest $request): Task
    {
        return $this->taskManager->save(
            task: $this->taskFactory->create(
                id: $this->taskRepository->nextId(),
                crId: $request->id,
                name: $request->name,
                roleAssignmentId: $request->roleAssignmentId,
            )
        );
    }
}
