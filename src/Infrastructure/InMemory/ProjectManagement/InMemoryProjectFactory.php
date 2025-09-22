<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ProjectManagement\Entities\Project;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;

final class InMemoryProjectFactory implements ProjectFactoryInterface
{
    public function __construct(private readonly ProjectRepositoryInterface $projectRepository) {}

    public function create(string $clientId, string $name): Project
    {
        $id = $this->projectRepository->nextId();

        return new Project(id: $id, clientId: $clientId, name: $name);
    }
}
