<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

final readonly class DeactivateClientRequest
{
    public function __construct(
        public string $clientId,
    ) {}
}
