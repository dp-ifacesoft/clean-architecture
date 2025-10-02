<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\RoleAssignmentId;

/**
 * Сущность Задачи.
 */
final readonly class Task extends AggregateRoot
{
    private function __construct(
        TaskId $id,

        /** @param ChangeRequestId $crId Идентификатор CR, к которому относится задача. */
        public ChangeRequestId $crId,

        /** @param TaskName $name Заголовок задачи. */
        public TaskName $name,

        /** @param ?RoleAssignmentId $roleAssignmentId Идентификатор назначения роли исполнителя для задачи (может отсутствовать). */
        public ?RoleAssignmentId $roleAssignmentId = null
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новую задачу.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $task = Task::create(id: 'task_123', crId: 'cr_456', name: 'Implement feature');.
     */
    public static function create(string $id, string $crId, string $name, ?string $roleAssignmentId = null): self
    {
        return new self(
            id: new TaskId($id),
            crId: new ChangeRequestId($crId),
            name: new TaskName($name),
            roleAssignmentId: $roleAssignmentId ? new RoleAssignmentId($roleAssignmentId) : null
        );
    }

    /**
     * Назначает задачу конкретному исполнителю/роли.
     * Возвращает новый экземпляр задачи с измененным назначением.
     * Как использовать: $newTask = $task->assignTo($roleAssignmentId);.
     */
    public function assignTo(?string $roleAssignmentId): self
    {
        return self::create(
            id: $this->id->value,
            crId: $this->crId->value,
            name: $this->name->value,
            roleAssignmentId: $roleAssignmentId
        );
    }

    /**
     * Переименовывает задачу.
     * Возвращает новый экземпляр задачи с измененным заголовком.
     * Как использовать: $newTask = $task->rename('Новый заголовок');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
            crId: $this->crId->value,
            name: $name,
            roleAssignmentId: $this->roleAssignmentId?->value
        );
    }
}
