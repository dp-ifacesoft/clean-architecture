<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\TaskTracking\Task;

interface TaskManagerInterface extends ManagerInterface
{
    public function save(Task $task): Task;
}
