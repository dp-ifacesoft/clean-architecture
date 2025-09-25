<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use App\Domain\TaskTracking\TaskEntity;

final class InMemoryTaskFactory implements TaskFactoryInterface
{
    public function __construct(private readonly TaskRepositoryInterface $taskRepository) {}

    public function create(string $crId, string $title, ?string $roleAssignmentId = null): TaskEntity
    {
        return TaskEntity::create(crId: $crId, title: $title, roleAssignmentId: $roleAssignmentId);
    }
}
