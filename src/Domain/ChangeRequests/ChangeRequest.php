<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;
use App\Domain\ProjectManagement\ProjectId;

/**
 * Сущность Change Request (CR).
 * Содержит принадлежность к проекту, заголовок, описание и признак активности.
 */
final readonly class ChangeRequest extends AggregateRoot
{
    public function __construct(
        Identifier $id,

        /** @param ProjectId $projectId Идентификатор проекта, к которому относится CR. */
        public ProjectId $projectId,

        /** @param ChangeRequestTitle $title Заголовок CR. */
        public ChangeRequestTitle $title,

        /** @param string $description Описание CR. */
        public string $description,

        /** @param bool $active Признак активности CR. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Перезаписывает описание CR.
     * Возвращает новый экземпляр CR с измененным описанием.
     * Как использовать: $newCr = $cr->rewriteDescription('Новое описание');.
     */
    public function rewriteDescription(string $description): self
    {
        return new self(
            id: $this->id,
            projectId: $this->projectId,
            title: $this->title,
            description: trim($description),
            active: $this->active
        );
    }

    /**
     * Переименовывает запрос на изменение.
     * Возвращает новый экземпляр CR с измененным заголовком.
     * Как использовать: $newCr = $cr->rename(new ChangeRequestTitle('Новый заголовок'));.
     */
    public function rename(ChangeRequestTitle $title): self
    {
        return new self(
            id: $this->id,
            projectId: $this->projectId,
            title: $title,
            description: $this->description,
            active: $this->active
        );
    }

    /**
     * Деактивирует CR.
     * Возвращает новый экземпляр CR с флагом неактивности.
     * Как использовать: $newCr = $cr->deactivate();.
     */
    public function deactivate(): self
    {
        return new self(
            id: $this->id,
            projectId: $this->projectId,
            title: $this->title,
            description: $this->description,
            active: false
        );
    }

    /**
     * Активирует CR.
     * Возвращает новый экземпляр CR с флагом активности.
     * Как использовать: $newCr = $cr->activate();.
     */
    public function activate(): self
    {
        return new self(
            id: $this->id,
            projectId: $this->projectId,
            title: $this->title,
            description: $this->description,
            active: true
        );
    }
}
