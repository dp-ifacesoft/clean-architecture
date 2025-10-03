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
 * Use-case переименования проекта.
 * Как использовать: вызвать execute() с RenameProjectInput.
 */
final readonly class RenameProjectUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ProjectManagerInterface $projectManager,
    ) {}

    /**
     * Переименовывает проект, если он существует, и сохраняет изменения.
     * Использование: передать DTO с идентификатором проекта и новым именем.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof RenameProjectInput) {
            throw new InvalidArgumentException('Expected RenameProjectInput.');
        }

        $project = $this->projectRepository->getById(
            id: $input->projectId
        );

        if (null === $project) {
            throw new RuntimeException('Project not found');
        }

        $this->projectManager->save(
            project: $project->rename(
                name: $input->name
            )
        );
    }
}
