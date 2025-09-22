<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ProjectManagement\Entities\Project;

interface ProjectManagerInterface
{
    public function save(Project $project): void;
}
