<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Task;

final class InMemoryTaskFactory implements TaskFactoryInterface
{
    public function __construct() {}

    public function create(string $id, string $crId, string $name, ?string $roleAssignmentId = null): Task
    {
        return Task::create(id: $id, crId: $crId, name: $name, roleAssignmentId: $roleAssignmentId);
    }
}
