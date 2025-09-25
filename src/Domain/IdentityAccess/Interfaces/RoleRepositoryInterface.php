<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\IdentityAccess\RoleEntity;

interface RoleRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?RoleEntity;
}
