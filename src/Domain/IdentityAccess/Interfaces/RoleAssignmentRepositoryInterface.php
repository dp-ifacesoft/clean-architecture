<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\Entities\RoleAssignment;

interface RoleAssignmentRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?RoleAssignment;

    public function save(RoleAssignment $assignment): void;
}
