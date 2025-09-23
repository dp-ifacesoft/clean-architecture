<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\RoleRepositoryInterface;
use App\Domain\IdentityAccess\RoleEntity;

final class InMemoryRoleRepository implements RoleRepositoryInterface
{
    /** @var array<string, RoleEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?RoleEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(RoleEntity $role): void
    {
        $this->items[$role->id()] = $role;
    }
}
