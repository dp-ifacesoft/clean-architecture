<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

final readonly class ProjectModelView
{
    public function __construct(
        public string $id,
        public string $clientId,
        public string $name,
        public bool   $active,
    )
    {
    }
}
