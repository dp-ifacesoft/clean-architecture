<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\WorkLogEntity;

interface WorkLogManagerInterface
{
    public function save(WorkLogEntity $workLog): void;
}
