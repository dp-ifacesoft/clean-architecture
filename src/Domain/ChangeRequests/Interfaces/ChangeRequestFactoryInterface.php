<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\Common\Interfaces\FactoryInterface;

interface ChangeRequestFactoryInterface extends FactoryInterface
{
    public function create(string $projectId, string $title, string $description): ChangeRequestEntity;
}
