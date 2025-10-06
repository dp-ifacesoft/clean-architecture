<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;

/**
 * Use-case для получения списка задач.
 * Как использовать: выполняет запрос и возвращает данные для отображения.
 */
final readonly class ListTasksUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private ChangeRequestRepositoryInterface $changeRequestRepository,
    ) {}

    /**
     * Выполняет use-case и возвращает данные для отображения.
     * Как использовать: передать входные данные, получить ModelView для View.
     *
     * @param ListTasksInput $input Входные данные
     *
     * @return ListTasksModelView Данные для отображения
     */
    public function execute(InputInterface $input): ListTasksModelView
    {
        $tasks = $this->taskRepository->findAll();
        $changeRequests = $this->changeRequestRepository->findAll();

        $taskModelViews = [];
        foreach ($tasks as $task) {
            $taskModelViews[] = new TaskModelView(
                id: $task->id->value,
                crId: $task->crId->value,
                name: $task->name->value,
                roleAssignmentId: $task->roleAssignmentId?->value,
            );
        }

        $changeRequestData = [];
        foreach ($changeRequests as $changeRequest) {
            $changeRequestData[] = [
                'id' => $changeRequest->id->value,
                'name' => $changeRequest->name->value,
            ];
        }

        return new ListTasksModelView(
            tasks: $taskModelViews,
            changeRequests: $changeRequestData,
        );
    }
}
