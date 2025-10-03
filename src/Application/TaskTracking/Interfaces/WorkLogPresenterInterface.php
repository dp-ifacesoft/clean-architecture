<?php

declare(strict_types=1);

namespace App\Application\TaskTracking\Interfaces;

use App\Application\TaskTracking\WorkLogModelView;
use App\Domain\TaskTracking\WorkLog;

interface WorkLogPresenterInterface
{
    public function present(WorkLog $workLog): WorkLogModelView;
}
