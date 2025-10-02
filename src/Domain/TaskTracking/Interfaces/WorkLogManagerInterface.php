<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\TaskTracking\WorkLog;

interface WorkLogManagerInterface extends ManagerInterface
{
    public function save(WorkLog $workLog): WorkLog;
}
