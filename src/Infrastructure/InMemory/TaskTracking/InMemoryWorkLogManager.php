<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Entities\WorkLog;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;

final class InMemoryWorkLogManager implements WorkLogManagerInterface
{
    public function __construct(private readonly WorkLogRepositoryInterface $workLogRepository) {}

    public function save(WorkLog $workLog): void
    {
        $this->workLogRepository->save($workLog);
    }
}
