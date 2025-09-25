<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\IdentityAccess\RoleAssignmentEntity;

interface RoleAssignmentManagerInterface extends ManagerInterface
{
    public function save(RoleAssignmentEntity $roleAssignment): void;
}
