<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\WorkLogEntity;

final class CreateWorkLogUseCase
{
    public function __construct(
        private readonly WorkLogManagerInterface $workLogManager,
    ) {}

    public function execute(CreateWorkLogRequest $request): WorkLogEntity
    {
        $workLog = WorkLogEntity::create(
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
