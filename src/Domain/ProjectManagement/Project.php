<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Abstracts\AggregateRoot;

/**
 * Сущность Проекта клиента.
 */
final readonly class Project extends AggregateRoot
{
    private function __construct(
        ProjectId $id,

        /** @param ClientId $clientId Идентификатор клиента-владельца проекта. */
        public ClientId $clientId,

        /** @param ProjectName $name Название проекта. */
        public ProjectName $name,

        /** @param bool $active Признак активности проекта. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новый проект.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $project = Project::create(id: 'project_123', clientId: 'client_456', name: 'My Project');.
     */
    public static function create(string $id, string $clientId, string $name, bool $active = true): self
    {
        return new self(
            id: new ProjectId($id),
            clientId: new ClientId($clientId),
            name: new ProjectName($name),
            active: $active
        );
    }

    /**
     * Переименовывает проект.
     * Возвращает новый экземпляр проекта с измененным названием.
     * Как использовать: $newProject = $project->rename('Новое имя');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
            clientId: $this->clientId->value,
            name: $name,
            active: $this->active
        );
    }

    /**
     * Деактивирует проект (мягкое удаление).
     * Возвращает новый экземпляр проекта с флагом неактивности.
     * Как использовать: $newProject = $project->deactivate();.
     */
    public function deactivate(): self
    {
        return self::create(
            id: $this->id->value,
            clientId: $this->clientId->value,
            name: $this->name->value,
            active: false
        );
    }

    /**
     * Активирует проект.
     * Возвращает новый экземпляр проекта с флагом активности.
     * Как использовать: $newProject = $project->activate();.
     */
    public function activate(): self
    {
        return self::create(
            id: $this->id->value,
            clientId: $this->clientId->value,
            name: $this->name->value,
            active: true
        );
    }
}
