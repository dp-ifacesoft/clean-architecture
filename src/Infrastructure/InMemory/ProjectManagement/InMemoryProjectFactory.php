<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use App\Domain\ProjectManagement\Project;
use App\Domain\ProjectManagement\ProjectId;
use App\Domain\ProjectManagement\ProjectName;

final class InMemoryProjectFactory implements ProjectFactoryInterface
{
    public function __construct(private readonly ProjectRepositoryInterface $projectRepository) {}

    public function create(ProjectId $id, ClientId $clientId, ProjectName $name): Project
    {
        return new Project(id: $id, clientId: $clientId, name: $name);
    }
}
