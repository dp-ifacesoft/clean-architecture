<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\IdentityAccess\PerformerId;
use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\WorkLog;
use App\Domain\TaskTracking\WorkLogDescription;
use App\Domain\TaskTracking\WorkLogId;
use DateTimeImmutable;

final class InMemoryWorkLogFactory implements WorkLogFactoryInterface
{
    public function __construct(private readonly WorkLogRepositoryInterface $workLogRepository) {}

    public function create(WorkLogId $id, TaskId $taskId, PerformerId $performerId, DateTimeImmutable $date, int $minutesSpent, WorkLogDescription $description): WorkLog
    {
        return new WorkLog(
            id: $id,
            taskId: $taskId,
            performerId: $performerId,
            date: $date,
            minutesSpent: $minutesSpent,
            description: $description,
        );
    }
}
