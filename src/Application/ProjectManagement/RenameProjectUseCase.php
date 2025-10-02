<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use App\Domain\ProjectManagement\ProjectName;
use RuntimeException;

final class RenameProjectUseCase
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ProjectManagerInterface $projectManager,
    ) {}

    public function execute(RenameProjectRequest $request): void
    {
        $project = $this->projectRepository->getById($request->projectId);
        if (null === $project) {
            throw new RuntimeException('Project not found');
        }
        $renamedProject = $project->rename(new ProjectName($request->name));
        $this->projectManager->save($renamedProject);
    }
}
