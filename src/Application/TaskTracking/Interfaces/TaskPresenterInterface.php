<?php

declare(strict_types=1);

namespace App\Application\TaskTracking\Interfaces;

use App\Application\TaskTracking\TaskModelView;
use App\Domain\TaskTracking\Task;

interface TaskPresenterInterface
{
    public function present(Task $task): TaskModelView;
}
