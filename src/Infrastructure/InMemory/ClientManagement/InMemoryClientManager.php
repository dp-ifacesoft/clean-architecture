<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Entities\Client;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

final class InMemoryClientManager implements ClientManagerInterface
{
    public function __construct(private readonly ClientRepositoryInterface $clientRepository) {}

    public function save(Client $client): void
    {
        $this->clientRepository->save($client);
    }
}
