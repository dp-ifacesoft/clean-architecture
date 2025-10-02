<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\IdentityAccess\PerformerId;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\WorkLog;
use App\Domain\TaskTracking\WorkLogDescription;
use App\Domain\TaskTracking\WorkLogId;
use DateTimeImmutable;

interface WorkLogFactoryInterface extends FactoryInterface
{
    public function create(WorkLogId $id, TaskId $taskId, PerformerId $performerId, DateTimeImmutable $date, int $minutesSpent, WorkLogDescription $description): WorkLog;
}
