<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Entities\WorkLog;
use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;

final class CreateWorkLogUseCase
{
    public function __construct(
        private readonly WorkLogFactoryInterface $workLogFactory,
        private readonly WorkLogManagerInterface $workLogManager,
    ) {}

    public function execute(CreateWorkLogRequest $request): WorkLog
    {
        $workLog = WorkLog::create(
            factory: $this->workLogFactory,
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
