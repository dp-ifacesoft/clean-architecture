<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\ProjectManagement\Project;
use App\Domain\ProjectManagement\ProjectId;
use App\Domain\ProjectManagement\ProjectName;

interface ProjectFactoryInterface extends FactoryInterface
{
    public function create(ProjectId $id, ClientId $clientId, ProjectName $name): Project;
}
