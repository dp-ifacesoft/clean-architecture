<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\IdentityAccess;

use App\Domain\IdentityAccess\Interfaces\RoleAssignmentRepositoryInterface;
use App\Domain\IdentityAccess\RoleAssignment;

final class InMemoryRoleAssignmentRepository implements RoleAssignmentRepositoryInterface
{
    /** @var array<string, RoleAssignment> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?RoleAssignment
    {
        return $this->items[$id] ?? null;
    }

    public function save(RoleAssignment $roleAssignment): void
    {
        $this->items[$roleAssignment->id->value] = $roleAssignment;
    }
}
