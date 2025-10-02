<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;

/**
 * Сущность Клиента.
 * Содержит имя и признак активности. Позволяет переименовывать и (де)активировать.
 */
final readonly class Client extends AggregateRoot
{
    public function __construct(
        // Идентификатор клиента
        Identifier $id,

        // Имя клиента
        public ClientName $name,

        // Признак активности клиента
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Переименовывает клиента.
     * Возвращает новый экземпляр клиента с измененным именем.
     * Как использовать: $newClient = $client->rename(new ClientName('Новое имя'));.
     */
    public function rename(ClientName $name): self
    {
        return new self(
            id: $this->id,
            name: $name,
            active: $this->active
        );
    }

    /**
     * Деактивирует клиента (мягкое удаление).
     * Возвращает новый экземпляр клиента с флагом неактивности.
     * Как использовать: $newClient = $client->deactivate();.
     */
    public function deactivate(): self
    {
        return new self(
            id: $this->id,
            name: $this->name,
            active: false
        );
    }

    /**
     * Активирует клиента.
     * Возвращает новый экземпляр клиента с флагом активности.
     * Как использовать: $newClient = $client->activate();.
     */
    public function activate(): self
    {
        return new self(
            id: $this->id,
            name: $this->name,
            active: true
        );
    }
}
