<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\Common\Interfaces\FactoryInterface;

interface ChangeRequestFactoryInterface extends FactoryInterface
{
    public function create(string $id, string $projectId, string $name, string $description): ChangeRequest;
}
