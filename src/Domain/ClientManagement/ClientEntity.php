<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class ClientEntity extends AggregateRoot
{
    private string $name;
    private bool $active;
    private ?ClientRepositoryInterface $clientRepository = null;
    private ?ClientManagerInterface $clientManager = null;

    private function __construct(string $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    /**
     * Возвращает имя клиента.
     * Используется для получения текущего имени клиента в системе.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Проверяет, активен ли клиент.
     * Возвращает true, если клиент активен и может участвовать в проектах.
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Создает новый экземпляр клиента с внедрением зависимостей.
     * Используется для создания клиента с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string $name,
        ?ClientRepositoryInterface $clientRepository = null,
        ?ClientManagerInterface $clientManager = null,
    ): self {
        $client = new self(id: uniqid('client_', true), name: $name);
        $client->setClientRepository($clientRepository);
        $client->setClientManager($clientManager);

        return $client;
    }

    /**
     * Переименовывает клиента.
     * Изменяет имя клиента с валидацией на пустоту и корректность данных.
     */
    public function rename(string $name): void
    {
        $this->validateAndSetName($name);
    }

    /**
     * Деактивирует клиента.
     * Устанавливает статус неактивного, что исключает клиента из активных операций.
     */
    public function deactivate(): void
    {
        $this->active = false;
    }

    /**
     * Активирует клиента.
     * Устанавливает статус активного, что позволяет клиенту участвовать в проектах.
     */
    public function activate(): void
    {
        $this->active = true;
    }

    /**
     * Сохраняет клиента через менеджер.
     * Делегирует операцию сохранения клиента переданному менеджеру для персистентности.
     */
    public function save(ClientManagerInterface $manager): void
    {
        $manager->save($this);
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Client name cannot be empty');
        }
        $this->name = $name;
    }

    private function setClientRepository(?ClientRepositoryInterface $clientRepository): void
    {
        $this->clientRepository = $clientRepository;
    }

    private function setClientManager(?ClientManagerInterface $clientManager): void
    {
        $this->clientManager = $clientManager;
    }
}
