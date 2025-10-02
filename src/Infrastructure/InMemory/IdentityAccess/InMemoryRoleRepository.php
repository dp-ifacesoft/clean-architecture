<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\RoleRepositoryInterface;
use App\Domain\IdentityAccess\Role;

final class InMemoryRoleRepository implements RoleRepositoryInterface
{
    /** @var array<string, Role> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?Role
    {
        return $this->items[$id] ?? null;
    }

    public function save(Role $role): void
    {
        $this->items[$role->id->value] = $role;
    }
}
