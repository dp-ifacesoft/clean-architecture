<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\IdentityAccess\PerformerId;
use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\WorkLog;
use App\Domain\TaskTracking\WorkLogDescription;
use App\Domain\TaskTracking\WorkLogId;

final class CreateWorkLogUseCase
{
    public function __construct(
        private readonly WorkLogFactoryInterface $workLogFactory,
        private readonly WorkLogManagerInterface $workLogManager,
        private readonly WorkLogRepositoryInterface $workLogRepository,
    ) {}

    /**
     * Создает запись WorkLog через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными записи, вернется доменная сущность WorkLog.
     */
    public function execute(CreateWorkLogRequest $request): WorkLog
    {
        $id = new WorkLogId($this->workLogRepository->nextId());
        $taskId = new TaskId($request->taskId);
        $performerId = new PerformerId($request->performerId);
        $description = new WorkLogDescription($request->description);

        $workLog = $this->workLogFactory->create(
            id: $id,
            taskId: $taskId,
            performerId: $performerId,
            date: $request->date,
            minutesSpent: $request->minutesSpent,
            description: $description,
        );
        $this->workLogManager->save($workLog);

        return $workLog;
    }
}
