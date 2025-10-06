<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\ListProjectsInput;
use App\Application\ProjectManagement\ListProjectsModelView;
use App\Application\ProjectManagement\ListProjectsUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка проектов.
 * Показывает все проекты и формы для работы с ними.
 */
#[Route('/projects', name: 'projects_list', methods: ['GET'])]
final readonly class ListProjectsController
{
    public function __construct(
        private ListProjectsUseCase $listProjectsUseCase,
    ) {}

    /**
     * Отображает список всех проектов.
     * Как использовать: GET запрос на /projects.
     */
    public function __invoke(ListProjectsInput $listProjectsInput): ListProjectsModelView
    {
        return $this->listProjectsUseCase->execute(
            input: $listProjectsInput
        );
    }
}
