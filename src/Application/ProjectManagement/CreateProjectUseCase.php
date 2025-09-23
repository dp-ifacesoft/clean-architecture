<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\ProjectEntity;

final readonly class CreateProjectUseCase
{
    public function __construct(
        private readonly ProjectFactoryInterface $projectFactory,
        private readonly ProjectManagerInterface $projectManager,
        private readonly ProjectPresenterInterface $projectPresenter,
    ) {}

    public function execute(CreateProjectRequest $request): ProjectModelView
    {
        $project = ProjectEntity::create(factory: $this->projectFactory, clientId: $request->clientId, name: $request->name);
        $project->save(manager: $this->projectManager);

        return $this->projectPresenter->present($project);
    }
}
