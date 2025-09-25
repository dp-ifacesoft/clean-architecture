<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\WorkLogEntity;

final class CreateWorkLogUseCase
{
    public function __construct(
        private readonly WorkLogFactoryInterface $workLogFactory,
        private readonly WorkLogManagerInterface $workLogManager,
    ) {}

    /**
     * Создает запись WorkLog через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными записи, вернется доменная сущность WorkLog.
     */
    public function execute(CreateWorkLogRequest $request): WorkLogEntity
    {
        $workLog = $this->workLogFactory->create(
            taskId: $request->taskId,
            performerId: $request->performerId,
            date: $request->date,
            minutesSpent: $request->minutesSpent,
            description: $request->description,
        );
        $workLog->save(manager: $this->workLogManager);

        return $workLog;
    }
}
