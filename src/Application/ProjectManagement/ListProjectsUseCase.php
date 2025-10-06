<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;

/**
 * UseCase для получения списка проектов.
 * Как использовать: передать входной DTO; в ответ получить модель представления с проектами и клиентами.
 */
final readonly class ListProjectsUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
        private ClientRepositoryInterface $clientRepository,
    ) {}

    /**
     * Выполняет получение списка проектов.
     *
     * @param ListProjectsInput $input Входные данные запроса
     *
     * @return ListProjectsModelView Модель представления с проектами и клиентами
     */
    public function execute(InputInterface $input): ListProjectsModelView
    {
        return new ListProjectsModelView(
            projects: $this->projectRepository->findAll()->toArray(),
            clients: $this->clientRepository->findAll()->toArray(),
        );
    }
}
