<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\ListClientsInput;
use App\Application\ClientManagement\ListClientsModelView;
use App\Application\ClientManagement\ListClientsUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка клиентов.
 * Показывает всех клиентов и формы для работы с ними.
 */
#[Route('/clients', name: 'clients_list', methods: ['GET'])]
final readonly class ListClientsController
{
    public function __construct(
        private ListClientsUseCase $listClientsUseCase,
    ) {}

    /**
     * Отображает список всех клиентов.
     * Как использовать: GET запрос на /clients.
     */
    public function __invoke(ListClientsInput $input): ListClientsModelView
    {
        return $this->listClientsUseCase->execute(
            input: $input
        );
    }
}
