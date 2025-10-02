<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;

final class InMemoryClientManager implements ClientManagerInterface
{
    public function __construct() {}

    /**
     * Сохраняет клиента в APCu с ключом `get_class($client) . '_' . $client->id->value`.
     */
    public function save(Client $client): Client
    {
        $key = $client::class . '_' . $client->id->value;
        $serialized = json_encode($client, \JSON_THROW_ON_ERROR);
        apcu_store($key, $serialized);

        return $client;
    }
}
