<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use RuntimeException;

final class RenameProjectUseCase
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ProjectManagerInterface    $projectManager,
    )
    {
    }

    public function execute(RenameProjectRequest $request): void
    {
        $project = $this->projectRepository->getById($request->projectId);
        if (null === $project) {
            throw new RuntimeException('Project not found');
        }
        $project->rename($request->name);
        $project->save(manager: $this->projectManager);
    }
}
