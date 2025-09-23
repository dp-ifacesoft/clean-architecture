<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\ClientEntity;

interface ClientFactoryInterface
{
    public function create(string $name): ClientEntity;
}
