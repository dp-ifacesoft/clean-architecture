<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;

final class InMemoryWorkLogManager implements WorkLogManagerInterface
{
    public function __construct(private readonly WorkLogRepositoryInterface $workLogRepository) {}

    public function save(WorkLogEntity $workLog): void
    {
        $this->workLogRepository->save($workLog);
    }
}
