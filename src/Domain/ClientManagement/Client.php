<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final readonly class Client extends AggregateRoot
{
    public string $name;
    public bool $active;

    public function __construct(ClientId $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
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

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Client name cannot be empty');
        }
        $this->name = $name;
    }
}
