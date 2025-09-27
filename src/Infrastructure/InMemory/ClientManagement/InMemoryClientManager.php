<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;

final class InMemoryClientManager implements ClientManagerInterface
{
    public function __construct(private readonly InMemoryClientRepository $clientRepository)
    {
    }

    /**
     * Сохраняет клиента в хранилище InMemory через конкретный репозиторий.
     */
    public function save(Client $client): void
    {
        $this->clientRepository->save($client);
    }
}
