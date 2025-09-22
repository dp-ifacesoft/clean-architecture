<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Entities\Client;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

final class InMemoryClientFactory implements ClientFactoryInterface
{
    public function __construct(private readonly ClientRepositoryInterface $clientRepository) {}

    public function create(string $name): Client
    {
        $id = $this->clientRepository->nextId();

        return new Client(id: $id, name: $name);
    }
}
