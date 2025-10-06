<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Infrastructure\Common\Abstracts\ApcuRepository;

/**
 * Менеджер клиентов с APCu хранилищем.
 * Сохраняет клиента в APCu с ключом `get_class($client) . '_' . $client->id->value`.
 */
final readonly class InMemoryClientManager extends ApcuRepository implements ClientManagerInterface
{
    /**
     * Сохраняет клиента в APCu хранилище.
     * Ключ формируется как `get_class($client) . '_' . $client->id->value`.
     * Как использовать: передать клиента для сохранения, на выходе получить сохраненного клиента.
     */
    public function save(Client $client): Client
    {
        $key = $client::class . '_' . $client->id->value;
        $this->set($key, $client);

        return $client;
    }
}
