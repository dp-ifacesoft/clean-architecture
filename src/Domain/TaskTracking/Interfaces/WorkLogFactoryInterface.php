<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;
use DateTimeImmutable;

interface WorkLogFactoryInterface extends FactoryInterface
{
    public function create(string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description): WorkLogEntity;
}
