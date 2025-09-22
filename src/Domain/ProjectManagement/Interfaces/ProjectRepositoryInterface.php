<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ProjectManagement\Entities\Project;

interface ProjectRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?Project;

    public function save(Project $project): void;
}
