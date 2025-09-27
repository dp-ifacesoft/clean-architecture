<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class CreateTaskRequest
{
    public function __construct(
        public string  $crId,
        public string  $title,
        public ?string $roleAssignmentId = null,
    )
    {
    }
}
