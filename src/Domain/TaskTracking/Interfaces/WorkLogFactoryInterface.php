<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\WorkLog;
use DateTimeImmutable;

interface WorkLogFactoryInterface
{
    public function create(string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description): WorkLog;
}
