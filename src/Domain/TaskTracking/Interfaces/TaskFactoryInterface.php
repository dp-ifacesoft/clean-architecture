<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\Task;

interface TaskFactoryInterface
{
    public function create(string $crId, string $title, ?string $roleAssignmentId = null): Task;
}
