<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\Task;

interface TaskManagerInterface
{
    public function save(Task $task): void;
}
