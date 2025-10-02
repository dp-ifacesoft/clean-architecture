<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use RuntimeException;

final class DescribeWorkLogUseCase
{
    public function __construct(
        private readonly WorkLogRepositoryInterface $workLogRepository,
        private readonly WorkLogManagerInterface $workLogManager,
    ) {}

    public function execute(DescribeWorkLogRequest $request): void
    {
        $workLog = $this->workLogRepository->getById(
            $request->workLogId
        );

        if (null === $workLog) {
            throw new RuntimeException('WorkLog not found');
        }

        $this->workLogManager->save(
            workLog: $workLog->describe($request->description)
        );
    }
}
