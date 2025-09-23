<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectManagerInterface
{
    public function save(ProjectEntity $project): void;
}
