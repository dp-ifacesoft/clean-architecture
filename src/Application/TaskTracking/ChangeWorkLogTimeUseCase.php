<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use RuntimeException;

final class ChangeWorkLogTimeUseCase
{
    public function __construct(
        private readonly WorkLogRepositoryInterface $workLogRepository,
        private readonly WorkLogManagerInterface $workLogManager,
    ) {}

    public function execute(ChangeWorkLogTimeRequest $request): void
    {
        $workLog = $this->workLogRepository->getById($request->workLogId);
        if (null === $workLog) {
            throw new RuntimeException('WorkLog not found');
        }
        $updatedWorkLog = $workLog->changeTime($request->minutesSpent);
        $this->workLogManager->save($updatedWorkLog);
    }
}
