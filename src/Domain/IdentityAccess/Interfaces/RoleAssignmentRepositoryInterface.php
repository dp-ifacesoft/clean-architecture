<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\IdentityAccess\RoleAssignment;
use App\Domain\IdentityAccess\RoleAssignmentCollection;

interface RoleAssignmentRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?RoleAssignment;

    /**
     * Возвращает все RoleAssignments.
     * Только операции чтения (query).
     */
    public function findAll(): RoleAssignmentCollection;
}
