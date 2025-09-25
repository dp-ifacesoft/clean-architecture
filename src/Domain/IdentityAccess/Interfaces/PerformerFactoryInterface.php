<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\IdentityAccess\PerformerEntity;

interface PerformerFactoryInterface extends FactoryInterface
{
    public function create(string $displayName): PerformerEntity;
}
