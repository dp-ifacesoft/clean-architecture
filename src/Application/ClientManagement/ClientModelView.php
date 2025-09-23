<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

final readonly class ClientModelView
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $active,
    ) {}
}
