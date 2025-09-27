<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement\Interfaces;

use App\Application\ProjectManagement\ProjectModelView;
use App\Domain\ProjectManagement\Project;

interface ProjectPresenterInterface
{
    public function present(Project $project): ProjectModelView;
}
