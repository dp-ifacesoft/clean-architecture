<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\TaskEntity;

interface TaskManagerInterface
{
    public function save(TaskEntity $task): void;
}
