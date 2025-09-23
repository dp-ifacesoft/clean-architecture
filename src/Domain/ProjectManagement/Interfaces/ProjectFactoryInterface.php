<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectFactoryInterface
{
    public function create(string $clientId, string $name): ProjectEntity;
}
