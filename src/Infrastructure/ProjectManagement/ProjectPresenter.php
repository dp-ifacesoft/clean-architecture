<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Application\ProjectManagement\ProjectModelView;
use App\Domain\ProjectManagement\ProjectEntity;

final readonly class ProjectPresenter implements ProjectPresenterInterface
{
    public function present(ProjectEntity $project): ProjectModelView
    {
        return new ProjectModelView(
            id: $project->id(),
            clientId: $project->clientId,
            name: $project->getName(),
            active: $project->isActive(),
        );
    }
}
