<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

final readonly class CreateProjectRequest
{
    public function __construct(
        public string $clientId,
        public string $name,
    )
    {
    }
}
