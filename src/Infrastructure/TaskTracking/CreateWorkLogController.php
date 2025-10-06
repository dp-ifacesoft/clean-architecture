<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking;

use App\Application\TaskTracking\CreateWorkLogInput;
use App\Application\TaskTracking\CreateWorkLogUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для создания записи о работе.
 * Создает новую запись о работе через use-case.
 */
#[Route('/work-logs/create', name: 'work_logs_create', methods: ['POST'])]
final readonly class CreateWorkLogController
{
    public function __construct(
        private CreateWorkLogUseCase $createWorkLogUseCase,
    ) {}

    /**
     * Создает новую запись о работе.
     * Как использовать: POST запрос с параметрами taskId, performerId, hours и description.
     */
    public function __invoke(CreateWorkLogInput $createWorkLogInput): void
    {
        $this->createWorkLogUseCase->execute(
            input: $createWorkLogInput
        );
    }
}
