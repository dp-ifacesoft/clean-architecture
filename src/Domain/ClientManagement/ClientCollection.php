<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Client.
 * Обеспечивает типобезопасное хранение клиентов и вспомогательные операции.
 *
 * @extends Collection<Client>
 */
final class ClientCollection extends Collection
{
    /**
     * Добавляет клиента в коллекцию.
     * Как использовать: $collection->add($client);.
     */
    public function add(Client $client): void
    {
        $this->addItem(item: $client);
    }

    /**
     * Возвращает новую коллекцию только активных клиентов.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $c): bool => $c->active
        )));
    }
}
