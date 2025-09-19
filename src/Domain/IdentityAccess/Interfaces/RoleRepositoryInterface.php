<?php

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\Entities\Role;

interface RoleRepositoryInterface
{
    public function nextId(): string;
    public function getById(string $id): ?Role;
    public function save(Role $role): void;
}
