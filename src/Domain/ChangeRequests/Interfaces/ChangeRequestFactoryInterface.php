<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;

interface ChangeRequestFactoryInterface
{
    public function create(string $projectId, string $title, string $description): ChangeRequestEntity;
}
