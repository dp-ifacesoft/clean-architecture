<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use RuntimeException;

final class DeactivateProjectUseCase
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ProjectManagerInterface $projectManager,
    ) {}

    public function execute(DeactivateProjectRequest $request): void
    {
        $project = $this->projectRepository->getById($request->projectId);
        if (null === $project) {
            throw new RuntimeException('Project not found');
        }
        $deactivatedProject = $project->deactivate();
        $this->projectManager->save($deactivatedProject);
    }
}
