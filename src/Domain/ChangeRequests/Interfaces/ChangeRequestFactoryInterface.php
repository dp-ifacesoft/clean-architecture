<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\Common\Interfaces\FactoryInterface;

interface ChangeRequestFactoryInterface extends FactoryInterface
{
    public function create(ChangeRequestId $id, string $projectId, string $title, string $description): ChangeRequest;
}
