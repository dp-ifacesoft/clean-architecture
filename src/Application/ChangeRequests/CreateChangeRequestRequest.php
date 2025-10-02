<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

final readonly class CreateChangeRequestRequest
{
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
    ) {}
}
