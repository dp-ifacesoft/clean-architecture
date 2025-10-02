<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;

/**
 * Сущность Роли.
 */
final readonly class Role extends AggregateRoot
{
    public function __construct(
        Identifier $id,

        /** @param RoleName $name Название роли. */
        public RoleName $name,

        /** @param bool $active Признак активности роли. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Переименовывает роль.
     * Возвращает новый экземпляр роли с измененным названием.
     * Как использовать: $newRole = $role->rename(new RoleName('Новое название'));.
     */
    public function rename(RoleName $name): self
    {
        return new self(
            id: $this->id,
            name: $name,
            active: $this->active
        );
    }

    /**
     * Деактивирует роль.
     * Возвращает новый экземпляр роли с флагом неактивности.
     * Как использовать: $newRole = $role->deactivate();.
     */
    public function deactivate(): self
    {
        return new self(
            id: $this->id,
            name: $this->name,
            active: false
        );
    }

    /**
     * Активирует роль.
     * Возвращает новый экземпляр роли с флагом активности.
     * Как использовать: $newRole = $role->activate();.
     */
    public function activate(): self
    {
        return new self(
            id: $this->id,
            name: $this->name,
            active: true
        );
    }
}
