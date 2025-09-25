<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\IdentityAccess\RoleEntity;

interface RoleFactoryInterface extends FactoryInterface
{
    public function create(string $name): RoleEntity;
}
