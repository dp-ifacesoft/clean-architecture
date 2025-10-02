<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class CreateTaskRequest
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $roleAssignmentId = null,
    ) {}
}
