<?php

declare(strict_types=1);

namespace App\Infrastructure\IdentityAccess;

use App\Application\IdentityAccess\CreatePerformerInput;
use App\Application\IdentityAccess\CreatePerformerModelView;
use App\Application\IdentityAccess\CreatePerformerUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для создания исполнителя.
 * Создает нового исполнителя через use-case и отображает результат.
 */
#[Route('/performers/create', name: 'performers_create', methods: ['POST'])]
final readonly class CreatePerformerController
{
    public function __construct(
        private CreatePerformerUseCase $createPerformerUseCase,
    ) {}

    /**
     * Создает нового исполнителя.
     * Как использовать: POST запрос с параметром name.
     */
    public function __invoke(CreatePerformerInput $createPerformerInput): CreatePerformerModelView
    {
        return $this->createPerformerUseCase->execute(
            input: $createPerformerInput
        );
    }
}
