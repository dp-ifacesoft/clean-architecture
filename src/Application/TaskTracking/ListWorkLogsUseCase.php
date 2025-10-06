<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;

/**
 * Use-case для получения списка записей о работе.
 * Как использовать: выполняет запрос и возвращает данные для отображения.
 */
final readonly class ListWorkLogsUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private WorkLogRepositoryInterface $workLogRepository,
        private TaskRepositoryInterface $taskRepository,
        private PerformerRepositoryInterface $performerRepository,
    ) {}

    /**
     * Выполняет use-case и возвращает данные для отображения.
     * Как использовать: передать входные данные, получить ModelView для View.
     *
     * @param ListWorkLogsInput $input Входные данные
     *
     * @return ListWorkLogsModelView Данные для отображения
     */
    public function execute(InputInterface $input): ListWorkLogsModelView
    {
        $workLogs = $this->workLogRepository->findAll();
        $tasks = $this->taskRepository->findAll();
        $performers = $this->performerRepository->findAll();

        $workLogModelViews = [];
        foreach ($workLogs as $workLog) {
            $workLogModelViews[] = new WorkLogModelView(
                id: $workLog->id->value,
                taskId: $workLog->taskId->value,
                performerId: $workLog->performerId->value,
                date: $workLog->date->format('Y-m-d'),
                minutesSpent: $workLog->minutesSpent,
                description: $workLog->description->value
            );
        }

        $taskData = [];
        foreach ($tasks as $task) {
            $taskData[] = [
                'id' => $task->id->value,
                'name' => $task->name->value,
            ];
        }

        $performerData = [];
        foreach ($performers as $performer) {
            $performerData[] = [
                'id' => $performer->id->value,
                'name' => $performer->name->value,
            ];
        }

        return new ListWorkLogsModelView(
            workLogs: $workLogModelViews,
            tasks: $taskData,
            performers: $performerData,
        );
    }
}
