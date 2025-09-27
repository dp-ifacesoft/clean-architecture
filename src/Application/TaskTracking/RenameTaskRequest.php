<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class RenameTaskRequest
{
    public function __construct(
        public string $taskId,
        public string $title,
    )
    {
    }
}
