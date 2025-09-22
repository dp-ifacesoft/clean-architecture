<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

final readonly class RenameClientRequest
{
    public function __construct(
        public string $clientId,
        public string $name,
    ) {}
}
