<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;

final class InMemoryClientFactory implements ClientFactoryInterface
{
    public function __construct() {}

    public function create(string $id, string $name): Client
    {
        return Client::create(id: $id, name: $name);
    }
}
