<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking;

use App\Application\TaskTracking\CreateTaskInput;
use App\Application\TaskTracking\CreateTaskUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для создания задачи.
 * Создает новую задачу через use-case.
 */
#[Route('/tasks/create', name: 'tasks_create', methods: ['POST'])]
final readonly class CreateTaskController
{
    public function __construct(
        private CreateTaskUseCase $createTaskUseCase,
    ) {}

    /**
     * Создает новую задачу.
     * Как использовать: POST запрос с параметрами name и changeRequestId.
     */
    public function __invoke(CreateTaskInput $createTaskInput): void
    {
        $this->createTaskUseCase->execute(
            input: $createTaskInput
        );
    }
}
