<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

final readonly class CreateClientRequest
{
    public function __construct(
        public string $name,
    ) {}
}
