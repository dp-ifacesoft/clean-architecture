<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\RoleEntity;

interface RoleRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?RoleEntity;

    public function save(RoleEntity $role): void;
}
