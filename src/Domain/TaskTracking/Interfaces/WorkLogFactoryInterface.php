<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\TaskTracking\WorkLog;
use DateTimeImmutable;

interface WorkLogFactoryInterface extends FactoryInterface
{
    public function create(string $id, string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description): WorkLog;
}
