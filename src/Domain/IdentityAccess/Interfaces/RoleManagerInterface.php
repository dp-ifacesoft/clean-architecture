<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\IdentityAccess\Role;

interface RoleManagerInterface extends ManagerInterface
{
    public function save(Role $role): void;
}
