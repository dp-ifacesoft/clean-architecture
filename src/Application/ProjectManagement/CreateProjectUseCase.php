<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\ProjectEntity;

final class CreateProjectUseCase
{
    public function __construct(
        private readonly ProjectFactoryInterface $projectFactory,
        private readonly ProjectManagerInterface $projectManager,
    ) {}

    public function execute(CreateProjectRequest $request): ProjectEntity
    {
        $project = ProjectEntity::create(factory: $this->projectFactory, clientId: $request->clientId, name: $request->name);
        $project->save(manager: $this->projectManager);

        return $project;
    }
}
