<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

final readonly class DeactivateProjectRequest
{
    public function __construct(
        public string $projectId,
    )
    {
    }
}
