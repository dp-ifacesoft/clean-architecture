<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\Common\Interfaces\ManagerInterface;

interface ChangeRequestManagerInterface extends ManagerInterface
{
    public function save(ChangeRequestEntity $changeRequest): void;
}
