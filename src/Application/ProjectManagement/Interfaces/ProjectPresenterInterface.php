<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement\Interfaces;

use App\Application\ProjectManagement\ProjectModelView;
use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectPresenterInterface
{
    public function present(ProjectEntity $project): ProjectModelView;
}
