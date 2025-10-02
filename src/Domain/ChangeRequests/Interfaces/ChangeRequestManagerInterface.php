<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\Common\Interfaces\ManagerInterface;

interface ChangeRequestManagerInterface extends ManagerInterface
{
    public function save(ChangeRequest $changeRequest): ChangeRequest;
}
