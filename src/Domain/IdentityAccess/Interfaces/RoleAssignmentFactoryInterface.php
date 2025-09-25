<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\IdentityAccess\RoleAssignmentEntity;

interface RoleAssignmentFactoryInterface extends FactoryInterface
{
    public function create(string $crId, string $performerId, string $roleId): RoleAssignmentEntity;
}
