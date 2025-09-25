<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\IdentityAccess\PerformerEntity;

interface PerformerManagerInterface extends ManagerInterface
{
    public function save(PerformerEntity $performer): void;
}
