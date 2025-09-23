<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?ProjectEntity;

    public function save(ProjectEntity $project): void;
}
