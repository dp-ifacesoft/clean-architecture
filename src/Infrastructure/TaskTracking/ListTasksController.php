<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking;

use App\Application\TaskTracking\ListTasksInput;
use App\Application\TaskTracking\ListTasksModelView;
use App\Application\TaskTracking\ListTasksUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка задач.
 * Показывает все задачи и формы для работы с ними.
 */
#[Route('/tasks', name: 'tasks_list', methods: ['GET'])]
final readonly class ListTasksController
{
    public function __construct(
        private ListTasksUseCase $listTasksUseCase,
    ) {}

    /**
     * Отображает список всех задач.
     * Как использовать: GET запрос на /tasks.
     */
    public function __invoke(ListTasksInput $input): ListTasksModelView
    {
        return $this->listTasksUseCase->execute(
            input: $input
        );
    }
}
