<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

final readonly class RenameProjectRequest
{
    public function __construct(
        public string $projectId,
        public string $name,
    )
    {
    }
}
