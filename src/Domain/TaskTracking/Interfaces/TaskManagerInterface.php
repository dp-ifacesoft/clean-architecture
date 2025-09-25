<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\TaskTracking\TaskEntity;

interface TaskManagerInterface extends ManagerInterface
{
    public function save(TaskEntity $task): void;
}
