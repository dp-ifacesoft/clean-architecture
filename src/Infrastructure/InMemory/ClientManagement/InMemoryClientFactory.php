<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\ClientEntity;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

final class InMemoryClientFactory implements ClientFactoryInterface
{
    public function __construct(private readonly ClientRepositoryInterface $clientRepository) {}

    public function create(string $name): ClientEntity
    {
        $id = $this->clientRepository->nextId();

        return new ClientEntity(id: $id, name: $name);
    }
}
