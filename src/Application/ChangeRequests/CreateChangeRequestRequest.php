<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

final readonly class CreateChangeRequestRequest
{
    public function __construct(
        public string $projectId,
        public string $title,
        public string $description,
    )
    {
    }
}
