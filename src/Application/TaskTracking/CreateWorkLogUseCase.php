<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\WorkLog;

final readonly class CreateWorkLogUseCase
{
    public function __construct(
        private WorkLogFactoryInterface $workLogFactory,
        private WorkLogManagerInterface $workLogManager,
        private WorkLogRepositoryInterface $workLogRepository,
    ) {}

    /**
     * Создает запись WorkLog через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными записи, вернется доменная сущность WorkLog.
     */
    public function execute(CreateWorkLogRequest $request): WorkLog
    {
        return $this->workLogManager->save(
            workLog: $this->workLogFactory->create(
                id: $this->workLogRepository->nextId(),
                taskId: $request->taskId,
                performerId: $request->performerId,
                date: $request->date,
                minutesSpent: $request->minutesSpent,
                description: $request->description,
            )
        );
    }
}
