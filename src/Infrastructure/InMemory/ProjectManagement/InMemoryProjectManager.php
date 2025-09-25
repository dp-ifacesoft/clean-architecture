<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\ProjectEntity;

final class InMemoryProjectManager implements ProjectManagerInterface
{
    public function __construct(private readonly InMemoryProjectRepository $projectRepository) {}

    /**
     * Сохраняет проект в хранилище InMemory через конкретный репозиторий.
     */
    public function save(ProjectEntity $project): void
    {
        $this->projectRepository->save($project);
    }
}
