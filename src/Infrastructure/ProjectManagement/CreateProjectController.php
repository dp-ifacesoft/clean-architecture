<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\CreateProjectInput;
use App\Application\ProjectManagement\CreateProjectUseCase;
use App\Application\ProjectManagement\ProjectModelView;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/projects/create', name: 'projects_create', methods: ['POST'])]
final readonly class CreateProjectController
{
    public function __construct(
        private CreateProjectUseCase $createProjectUseCase
    ) {}

    public function __invoke(CreateProjectInput $input): ProjectModelView
    {
        return $this->createProjectUseCase->execute(
            input: $input
        );
    }
}
