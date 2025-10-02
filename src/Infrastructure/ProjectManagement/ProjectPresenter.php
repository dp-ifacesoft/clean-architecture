<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Application\ProjectManagement\ProjectModelView;
use App\Domain\ProjectManagement\Project;

final readonly class ProjectPresenter implements ProjectPresenterInterface
{
    public function present(Project $project): ProjectModelView
    {
        return new ProjectModelView(
            id: $project->id->value,
            clientId: $project->clientId->value,
            name: $project->name->value,
            active: $project->active,
        );
    }
}
