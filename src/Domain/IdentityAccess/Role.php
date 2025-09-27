<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\Interfaces\RoleManagerInterface;
use App\Domain\IdentityAccess\Interfaces\RoleRepositoryInterface;
use InvalidArgumentException;

final class Role extends AggregateRoot
{
    private string $name;
    private bool $active;
    private ?RoleRepositoryInterface $roleRepository = null;
    private ?RoleManagerInterface $roleManager = null;

    private function __construct(string $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Role name cannot be empty');
        }
        $this->name = $name;
    }

    /**
     * Создает новый экземпляр роли с внедрением зависимостей.
     * Используется для создания роли с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                   $name,
        ?RoleRepositoryInterface $roleRepository = null,
        ?RoleManagerInterface    $roleManager = null,
    ): self
    {
        $role = new self(id: uniqid('role_', true), name: $name);
        $role->setRoleRepository($roleRepository);
        $role->setRoleManager($roleManager);

        return $role;
    }

    private function setRoleRepository(?RoleRepositoryInterface $roleRepository): void
    {
        $this->roleRepository = $roleRepository;
    }

    private function setRoleManager(?RoleManagerInterface $roleManager): void
    {
        $this->roleManager = $roleManager;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function rename(string $name): void
    {
        $this->validateAndSetName($name);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(RoleManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
