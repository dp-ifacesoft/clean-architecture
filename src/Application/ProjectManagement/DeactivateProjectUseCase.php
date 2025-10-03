<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Use-case деактивации проекта.
 * Как использовать: вызвать execute() с DeactivateProjectInput.
 */
final readonly class DeactivateProjectUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
        private ProjectManagerInterface $projectManager,
    ) {}

    /**
     * Деактивирует проект, если он существует, и сохраняет изменения.
     * Использование: передать DTO с идентификатором проекта.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof DeactivateProjectInput) {
            throw new InvalidArgumentException('Expected DeactivateProjectInput.');
        }

        $project = $this->projectRepository->getById(
            id: $input->projectId
        );

        if (null === $project) {
            throw new RuntimeException('Project not found');
        }

        $this->projectManager->save(
            project: $project->deactivate()
        );
    }
}
