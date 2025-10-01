<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use Random\RandomException;

final class InMemoryClientRepository implements ClientRepositoryInterface
{
    /** @var array<string, Client> */
    private array $items = [];

    /**
     * @throws RandomException
     */
    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(ClientId $id): ?Client
    {
        return $this->items[$id->value] ?? null;
    }

    public function save(Client $client): void
    {
        $this->items[$client->id->value] = $client;
    }
}
