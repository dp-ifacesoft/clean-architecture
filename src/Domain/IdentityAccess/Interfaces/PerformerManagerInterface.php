<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\IdentityAccess\Performer;

interface PerformerManagerInterface extends ManagerInterface
{
    public function save(Performer $performer): void;
}
