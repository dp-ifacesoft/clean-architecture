<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\WorkLog;

interface WorkLogManagerInterface
{
    public function save(WorkLog $workLog): void;
}
