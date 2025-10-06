<?php

declare(strict_types=1);

namespace App\Infrastructure\ChangeRequests;

use App\Application\ChangeRequests\ListChangeRequestsInput;
use App\Application\ChangeRequests\ListChangeRequestsModelView;
use App\Application\ChangeRequests\ListChangeRequestsUseCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка запросов на изменения.
 * Показывает все CR и формы для работы с ними.
 */
#[Route('/change-requests', name: 'change_requests_list', methods: ['GET'])]
final readonly class ListChangeRequestsController
{
    public function __construct(
        private ListChangeRequestsUseCase $listChangeRequestsUseCase,
    ) {}

    /**
     * Отображает список всех запросов на изменения.
     * Как использовать: GET запрос на /change-requests.
     */
    public function __invoke(Request $request): ListChangeRequestsModelView
    {
        return $this->listChangeRequestsUseCase->execute(
            input: new ListChangeRequestsInput()
        );
    }
}
