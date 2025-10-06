<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей RoleAssignment.
 *
 * @extends Collection<RoleAssignment>
 */
final class RoleAssignmentCollection extends Collection
{
    /**
     * Добавляет назначение роли в коллекцию.
     */
    public function add(RoleAssignment $roleAssignment): void
    {
        $this->addItem(item: $roleAssignment);
    }
}
