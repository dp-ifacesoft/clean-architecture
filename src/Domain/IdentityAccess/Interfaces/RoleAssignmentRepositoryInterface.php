<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\RoleAssignmentEntity;

interface RoleAssignmentRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?RoleAssignmentEntity;

    public function save(RoleAssignmentEntity $assignment): void;
}
