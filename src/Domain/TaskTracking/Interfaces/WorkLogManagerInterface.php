<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\TaskTracking\WorkLogEntity;

interface WorkLogManagerInterface extends ManagerInterface
{
    public function save(WorkLogEntity $workLog): void;
}
