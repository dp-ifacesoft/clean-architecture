<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\Common\Interfaces\ManagerInterface;
use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectManagerInterface extends ManagerInterface
{
    public function save(ProjectEntity $project): void;
}
