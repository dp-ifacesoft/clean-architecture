<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\ProjectManagement\ProjectId;

/**
 * Сущность Change Request (CR).
 * Содержит принадлежность к проекту, заголовок, описание и признак активности.
 */
final readonly class ChangeRequest extends AggregateRoot
{
    private function __construct(
        ChangeRequestId $id,

        /** @param ProjectId $projectId Идентификатор проекта, к которому относится CR. */
        public ProjectId $projectId,

        /** @param ChangeRequestName $name Заголовок CR. */
        public ChangeRequestName $name,

        /** @param string $description Описание CR. */
        public string $description,

        /** @param bool $active Признак активности CR. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новый Change Request.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $cr = ChangeRequest::create(id: 'cr_123', projectId: 'project_456', name: 'New Feature', description: 'Implement new feature');.
     */
    public static function create(string $id, string $projectId, string $name, string $description, bool $active = true): self
    {
        return new self(
            id: new ChangeRequestId($id),
            projectId: new ProjectId($projectId),
            name: new ChangeRequestName($name),
            description: trim($description),
            active: $active
        );
    }

    /**
     * Перезаписывает описание CR.
     * Возвращает новый экземпляр CR с измененным описанием.
     * Как использовать: $newCr = $cr->rewriteDescription('Новое описание');.
     */
    public function rewriteDescription(string $description): self
    {
        return self::create(
            id: $this->id->value,
            projectId: $this->projectId->value,
            name: $this->name->value,
            description: trim($description),
            active: $this->active
        );
    }

    /**
     * Переименовывает запрос на изменение.
     * Возвращает новый экземпляр CR с измененным заголовком.
     * Как использовать: $newCr = $cr->rename('Новый заголовок');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
            projectId: $this->projectId->value,
            name: $name,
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
        return self::create(
            id: $this->id->value,
            projectId: $this->projectId->value,
            name: $this->name->value,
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
        return self::create(
            id: $this->id->value,
            projectId: $this->projectId->value,
            name: $this->name->value,
            description: $this->description,
            active: true
        );
    }
}
