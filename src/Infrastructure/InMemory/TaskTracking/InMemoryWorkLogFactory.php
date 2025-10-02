<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\WorkLog;
use DateTimeImmutable;

final class InMemoryWorkLogFactory implements WorkLogFactoryInterface
{
    public function __construct() {}

    public function create(string $id, string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description): WorkLog
    {
        return WorkLog::create(
            id: $id,
            taskId: $taskId,
            performerId: $performerId,
            date: $date,
            minutesSpent: $minutesSpent,
            description: $description,
        );
    }
}
