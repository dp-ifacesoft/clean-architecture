<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\ClientEntity;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

final class InMemoryClientRepository implements ClientRepositoryInterface
{
    /** @var array<string, ClientEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?ClientEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(ClientEntity $client): void
    {
        $this->items[$client->id()] = $client;
    }
}
