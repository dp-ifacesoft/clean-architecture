<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;

/**
 * Назначение роли исполнителю в рамках конкретного CR.
 */
final readonly class RoleAssignment extends AggregateRoot
{
    public function __construct(
        Identifier $id,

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
     * Деактивирует назначение роли.
     * Возвращает новый экземпляр назначения с флагом неактивности.
     * Как использовать: $newAssignment = $assignment->deactivate();.
     */
    public function deactivate(): self
    {
        return new self(
            id: $this->id,
            crId: $this->crId,
            performerId: $this->performerId,
            roleId: $this->roleId,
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
        return new self(
            id: $this->id,
            crId: $this->crId,
            performerId: $this->performerId,
            roleId: $this->roleId,
            active: true
        );
    }
}
