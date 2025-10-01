<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final readonly class Project extends AggregateRoot
{
    public ClientId $clientId;
    public string $name;
    public bool $active;

    public function __construct(ProjectId $id, ClientId $clientId, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->clientId = $clientId;
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    /**
     * Переименовывает проект.
     * Изменяет название проекта с валидацией на пустоту и корректность данных.
     */
    public function rename(string $name): void
    {
        $this->validateAndSetName($name);
    }

    /**
     * Деактивирует проект.
     * Устанавливает статус неактивного, что исключает проект из активной работы.
     */
    public function deactivate(): void
    {
        $this->active = false;
    }

    /**
     * Активирует проект.
     * Устанавливает статус активного, что позволяет проекту принимать новые задачи.
     */
    public function activate(): void
    {
        $this->active = true;
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Project name cannot be empty');
        }
        $this->name = $name;
    }
}
