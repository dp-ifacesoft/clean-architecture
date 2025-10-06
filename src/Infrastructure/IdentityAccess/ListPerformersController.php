<?php

declare(strict_types=1);

namespace App\Infrastructure\IdentityAccess;

use App\Application\IdentityAccess\ListPerformersModelView;
use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка исполнителей.
 * Показывает всех исполнителей и формы для работы с ними.
 */
#[Route('/performers', name: 'performers_list', methods: ['GET'])]
final readonly class ListPerformersController
{
    public function __construct(
        private PerformerRepositoryInterface $performerRepository,
    ) {}

    /**
     * Отображает список всех исполнителей.
     * Как использовать: GET запрос на /performers.
     */
    public function __invoke(Request $request): ListPerformersModelView
    {
        $performers = $this->performerRepository->findAll();

        return new ListPerformersModelView(
            performers: $performers->toArray(),
        );
    }
}
