<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;

/**
 * Сущность Роли.
 */
final readonly class Role extends AggregateRoot
{
    private function __construct(
        RoleId $id,

        /** @param RoleName $name Название роли. */
        public RoleName $name,

        /** @param bool $active Признак активности роли. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новую роль.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $role = Role::create(id: 'role_123', name: 'Developer');.
     */
    public static function create(string $id, string $name, bool $active = true): self
    {
        return new self(
            id: new RoleId($id),
            name: new RoleName($name),
            active: $active
        );
    }

    /**
     * Переименовывает роль.
     * Возвращает новый экземпляр роли с измененным названием.
     * Как использовать: $newRole = $role->rename('Новое название');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
            active: true
        );
    }
}
