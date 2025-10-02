<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;

/**
 * Назначение роли исполнителю в рамках конкретного CR.
 */
final readonly class RoleAssignment extends AggregateRoot
{
    private function __construct(
        RoleAssignmentId $id,

        /** @param ChangeRequestId $crId Идентификатор CR. */
        public ChangeRequestId $crId,

        /** @param PerformerId $performerId Идентификатор исполнителя. */
        public PerformerId $performerId,

        /** @param RoleId $roleId Идентификатор роли. */
        public RoleId $roleId,

        /** @param bool $active Признак активности назначения. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новое назначение роли.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $assignment = RoleAssignment::create(id: 'assignment_123', crId: 'cr_456', performerId: 'performer_789', roleId: 'role_123');.
     */
    public static function create(string $id, string $crId, string $performerId, string $roleId, bool $active = true): self
    {
        return new self(
            id: new RoleAssignmentId($id),
            crId: new ChangeRequestId($crId),
            performerId: new PerformerId($performerId),
            roleId: new RoleId($roleId),
            active: $active
        );
    }

    /**
     * Деактивирует назначение роли.
     * Возвращает новый экземпляр назначения с флагом неактивности.
     * Как использовать: $newAssignment = $assignment->deactivate();.
     */
    public function deactivate(): self
    {
        return self::create(
            id: $this->id->value,
            crId: $this->crId->value,
            performerId: $this->performerId->value,
            roleId: $this->roleId->value,
            active: false
        );
    }

    /**
     * Активирует назначение роли.
     * Возвращает новый экземпляр назначения с флагом активности.
     * Как использовать: $newAssignment = $assignment->activate();.
     */
    public function activate(): self
    {
        return self::create(
            id: $this->id->value,
            crId: $this->crId->value,
            performerId: $this->performerId->value,
            roleId: $this->roleId->value,
            active: true
        );
    }
}
