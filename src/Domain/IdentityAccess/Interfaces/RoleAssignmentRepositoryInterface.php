<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\IdentityAccess\RoleAssignmentEntity;

interface RoleAssignmentRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?RoleAssignmentEntity;
}
