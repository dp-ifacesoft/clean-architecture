<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\Interfaces\RoleAssignmentManagerInterface;
use App\Domain\IdentityAccess\Interfaces\RoleAssignmentRepositoryInterface;
use InvalidArgumentException;

final class RoleAssignment extends AggregateRoot
{
    private readonly string $crId; // ChangeRequest ID
    private readonly string $performerId;
    private readonly string $roleId;
    private bool $active;
    private ?RoleAssignmentRepositoryInterface $roleAssignmentRepository = null;
    private ?RoleAssignmentManagerInterface $roleAssignmentManager = null;

    private function __construct(string $id, string $crId, string $performerId, string $roleId, bool $active = true)
    {
        parent::__construct($id);
        $this->crId = self::assertCrId($crId);
        $this->performerId = self::assertPerformerId($performerId);
        $this->roleId = self::assertRoleId($roleId);
        $this->active = $active;
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ('' === $crId) {
            throw new InvalidArgumentException('CR ID is required');
        }

        return $crId;
    }

    private static function assertPerformerId(string $performerId): string
    {
        $performerId = trim($performerId);
        if ('' === $performerId) {
            throw new InvalidArgumentException('Performer ID is required');
        }

        return $performerId;
    }

    private static function assertRoleId(string $roleId): string
    {
        $roleId = trim($roleId);
        if ('' === $roleId) {
            throw new InvalidArgumentException('Role ID is required');
        }

        return $roleId;
    }

    /**
     * Создает новый экземпляр назначения роли с внедрением зависимостей.
     * Используется для создания назначения роли с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                             $crId,
        string                             $performerId,
        string                             $roleId,
        ?RoleAssignmentRepositoryInterface $roleAssignmentRepository = null,
        ?RoleAssignmentManagerInterface    $roleAssignmentManager = null,
    ): self
    {
        $roleAssignment = new self(id: uniqid('role_assignment_', true), crId: $crId, performerId: $performerId, roleId: $roleId);
        $roleAssignment->setRoleAssignmentRepository($roleAssignmentRepository);
        $roleAssignment->setRoleAssignmentManager($roleAssignmentManager);

        return $roleAssignment;
    }

    private function setRoleAssignmentRepository(?RoleAssignmentRepositoryInterface $roleAssignmentRepository): void
    {
        $this->roleAssignmentRepository = $roleAssignmentRepository;
    }

    private function setRoleAssignmentManager(?RoleAssignmentManagerInterface $roleAssignmentManager): void
    {
        $this->roleAssignmentManager = $roleAssignmentManager;
    }

    public function getCrId(): string
    {
        return $this->crId;
    }

    public function getPerformerId(): string
    {
        return $this->performerId;
    }

    public function getRoleId(): string
    {
        return $this->roleId;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(RoleAssignmentManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
