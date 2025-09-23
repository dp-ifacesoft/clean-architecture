<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\ClientEntity;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

final class InMemoryClientManager implements ClientManagerInterface
{
    public function __construct(private readonly ClientRepositoryInterface $clientRepository) {}

    public function save(ClientEntity $client): void
    {
        $this->clientRepository->save($client);
    }
}
