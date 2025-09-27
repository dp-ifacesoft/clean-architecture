<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\IdentityAccess\RoleAssignment;

interface RoleAssignmentManagerInterface extends ManagerInterface
{
    public function save(RoleAssignment $roleAssignment): void;
}
