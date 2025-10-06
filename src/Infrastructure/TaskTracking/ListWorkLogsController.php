<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking;

use App\Application\TaskTracking\ListWorkLogsInput;
use App\Application\TaskTracking\ListWorkLogsModelView;
use App\Application\TaskTracking\ListWorkLogsUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка записей о работе.
 * Показывает все записи о работе и формы для работы с ними.
 */
#[Route('/work-logs', name: 'work_logs_list', methods: ['GET'])]
final readonly class ListWorkLogsController
{
    public function __construct(
        private ListWorkLogsUseCase $listWorkLogsUseCase,
    ) {}

    /**
     * Отображает список всех записей о работе.
     * Как использовать: GET запрос на /work-logs.
     */
    public function __invoke(ListWorkLogsInput $input): ListWorkLogsModelView
    {
        return $this->listWorkLogsUseCase->execute(
            input: $input
        );
    }
}
