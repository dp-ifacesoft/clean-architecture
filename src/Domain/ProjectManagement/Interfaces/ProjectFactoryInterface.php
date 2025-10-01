<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\ProjectManagement\Project;

interface ProjectFactoryInterface extends FactoryInterface
{
    public function create(ProjectId $id, string $clientId, string $name): Project;
}
