<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;

/**
 * Сущность Проекта клиента.
 */
final readonly class Project extends AggregateRoot
{
    public function __construct(
        Identifier $id,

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
     * Переименовывает проект.
     * Возвращает новый экземпляр проекта с измененным названием.
     * Как использовать: $newProject = $project->rename(new ProjectName('Новое имя'));.
     */
    public function rename(ProjectName $name): self
    {
        return new self(
            id: $this->id,
            clientId: $this->clientId,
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
        return new self(
            id: $this->id,
            clientId: $this->clientId,
            name: $this->name,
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
        return new self(
            id: $this->id,
            clientId: $this->clientId,
            name: $this->name,
            active: true
        );
    }
}
