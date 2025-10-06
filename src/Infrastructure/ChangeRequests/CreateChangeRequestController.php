<?php

declare(strict_types=1);

namespace App\Infrastructure\ChangeRequests;

use App\Application\ChangeRequests\ChangeRequestModelView;
use App\Application\ChangeRequests\CreateChangeRequestInput;
use App\Application\ChangeRequests\CreateChangeRequestUseCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для создания запроса на изменения.
 * Создает новый CR через use-case и отображает результат.
 */
#[Route('/change-requests/create', name: 'change_requests_create', methods: ['POST'])]
final readonly class CreateChangeRequestController
{
    public function __construct(
        private CreateChangeRequestUseCase $createChangeRequestUseCase,
    ) {}

    /**
     * Создает новый запрос на изменения.
     * Как использовать: POST запрос с параметрами name, projectId и description.
     */
    public function __invoke(Request $request): ChangeRequestModelView
    {
        $name = (string) $request->request->get('name', '');
        $projectId = (string) $request->request->get('projectId', '');
        $description = (string) $request->request->get('description', '');

        return $this->createChangeRequestUseCase->execute(new CreateChangeRequestInput(
            name: $name,
            projectId: $projectId,
            description: $description
        ));
    }
}
