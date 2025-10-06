<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\DeactivateProjectInput;
use App\Application\ProjectManagement\DeactivateProjectUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/projects/deactivate', name: 'projects_deactivate', methods: ['POST'])]
final readonly class DeactivateProjectController
{
    public function __construct(
        private DeactivateProjectUseCase $deactivateProjectUseCase,
    ) {}

    public function __invoke(DeactivateProjectInput $deactivateProjectInput): void
    {
        $this->deactivateProjectUseCase->execute(
            input: $deactivateProjectInput
        );
    }
}
