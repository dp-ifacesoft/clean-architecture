<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\Abstracts\AggregateRoot;

/**
 * Сущность Клиента.
 * Содержит имя и признак активности. Позволяет переименовывать и (де)активировать.
 */
final readonly class Client extends AggregateRoot
{
    private function __construct(
        // Идентификатор клиента
        ClientId $id,

        // Имя клиента
        public ClientName $name,

        // Признак активности клиента
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает нового клиента.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $client = Client::create(id: 'client_123', name: 'Acme Inc');.
     */
    public static function create(string $id, string $name, bool $active = true): self
    {
        return new self(
            id: new ClientId($id),
            name: new ClientName($name),
            active: $active
        );
    }

    /**
     * Переименовывает клиента.
     * Возвращает новый экземпляр клиента с измененным именем.
     * Как использовать: $newClient = $client->rename('Новое имя');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
            active: true
        );
    }
}
