<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Role.
 *
 * @extends Collection<Role>
 */
final class RoleCollection extends Collection
{
    /**
     * Добавляет роль в коллекцию.
     */
    public function add(Role $role): void
    {
        $this->addItem(item: $role);
    }

    /**
     * Возвращает новую коллекцию только активных ролей.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $r): bool => $r->active
        )));
    }
}
