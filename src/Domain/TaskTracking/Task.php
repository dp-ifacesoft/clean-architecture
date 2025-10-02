<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;
use App\Domain\IdentityAccess\RoleAssignmentId;

/**
 * Сущность Задачи.
 */
final readonly class Task extends AggregateRoot
{
    public function __construct(
        Identifier $id,

        /** @param ChangeRequestId $crId Идентификатор CR, к которому относится задача. */
        public ChangeRequestId $crId,

        /** @param TaskTitle $title Заголовок задачи. */
        public TaskTitle $title,

        /** @param ?RoleAssignmentId $roleAssignmentId Идентификатор назначения роли исполнителя для задачи (может отсутствовать). */
        public ?RoleAssignmentId $roleAssignmentId = null
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Назначает задачу конкретному исполнителю/роли.
     * Возвращает новый экземпляр задачи с измененным назначением.
     * Как использовать: $newTask = $task->assignTo($roleAssignmentId);.
     */
    public function assignTo(?RoleAssignmentId $roleAssignmentId): self
    {
        return new self(
            id: $this->id,
            crId: $this->crId,
            title: $this->title,
            roleAssignmentId: $roleAssignmentId
        );
    }

    /**
     * Переименовывает задачу.
     * Возвращает новый экземпляр задачи с измененным заголовком.
     * Как использовать: $newTask = $task->rename(new TaskTitle('Новый заголовок'));.
     */
    public function rename(TaskTitle $title): self
    {
        return new self(
            id: $this->id,
            crId: $this->crId,
            title: $title,
            roleAssignmentId: $this->roleAssignmentId
        );
    }
}
