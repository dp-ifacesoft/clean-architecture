<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\RenameProjectInput;
use App\Application\ProjectManagement\RenameProjectUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/projects/rename', name: 'projects_rename', methods: ['POST'])]
final readonly class RenameProjectController
{
    public function __construct(
        private RenameProjectUseCase $renameProjectUseCase,
    ) {}

    public function __invoke(RenameProjectInput $renameProjectInput): void
    {
        $this->renameProjectUseCase->execute(
            input: $renameProjectInput
        );
    }
}
