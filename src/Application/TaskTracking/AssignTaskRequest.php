<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class AssignTaskRequest
{
    public function __construct(
        public string  $taskId,
        public ?string $roleAssignmentId,
    )
    {
    }
}
