<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\IdentityAccess\RoleAssignmentId;
use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\TaskTitle;

final class InMemoryTaskFactory implements TaskFactoryInterface
{
    public function __construct(private readonly TaskRepositoryInterface $taskRepository) {}

    public function create(TaskId $id, ChangeRequestId $crId, TaskTitle $title, ?RoleAssignmentId $roleAssignmentId = null): Task
    {
        return new Task(id: $id, crId: $crId, title: $title, roleAssignmentId: $roleAssignmentId);
    }
}
