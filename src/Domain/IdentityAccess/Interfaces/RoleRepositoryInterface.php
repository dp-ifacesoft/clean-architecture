<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\IdentityAccess\Role;
use App\Domain\IdentityAccess\RoleCollection;

interface RoleRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?Role;

    /**
     * Возвращает все Roles.
     * Только операции чтения (query).
     */
    public function findAll(): RoleCollection;
}
