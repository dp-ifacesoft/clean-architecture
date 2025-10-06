<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientCollection;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use App\Infrastructure\Common\Abstracts\ApcuRepository;
use Random\RandomException;

/**
 * Репозиторий клиентов с APCu хранилищем.
 * Получает клиентов из APCu по ключу `Client::class . '_' . $clientId->value`.
 */
final readonly class InMemoryClientRepository extends ApcuRepository implements ClientRepositoryInterface
{
    /**
     * Генерирует новый идентификатор клиента.
     * Как использовать: получить строковый идентификатор для создания нового клиента.
     *
     * @throws RandomException
     */
    public function nextId(): string
    {
        return 'client_' . bin2hex(random_bytes(16));
    }

    /**
     * Находит клиента по идентификатору в APCu хранилище.
     * Как использовать: передать string идентификатор, на выходе получить клиента или null.
     */
    public function getById(string $id): ?Client
    {
        $key = Client::class . '_' . $id;
        $client = $this->get($key);

        return $client instanceof Client ? $client : null;
    }

    /**
     * Получает всех клиентов из APCu хранилища.
     * Как использовать: получить коллекцию всех клиентов в системе.
     */
    public function findAll(): ClientCollection
    {
        $clients = $this->getAllByPrefix(Client::class . '_');
        $filteredClients = array_filter($clients, fn ($client) => $client instanceof Client);

        return new ClientCollection($filteredClients);
    }
}
