<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class Client extends AggregateRoot
{
    private string $name;
    private bool $active;

    private function __construct(string $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Client name cannot be empty');
        }
        $this->name = $name;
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

}
