<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;

interface ChangeRequestManagerInterface
{
    public function save(ChangeRequestEntity $changeRequest): void;
}
