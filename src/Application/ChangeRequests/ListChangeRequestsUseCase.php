<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;

/**
 * Юзкейс для получения списка запросов на изменения.
 * Как использовать: выполнить для получения всех CR в системе.
 */
final readonly class ListChangeRequestsUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private ChangeRequestRepositoryInterface $changeRequestRepository,
        private ProjectRepositoryInterface $projectRepository,
    ) {}

    /**
     * Выполняет получение списка запросов на изменения.
     *
     * @param ListChangeRequestsInput $input Входные данные для получения CR
     *
     * @return ListChangeRequestsModelView Модель представления со списком CR и проектов
     */
    public function execute(InputInterface $input): ListChangeRequestsModelView
    {
        $changeRequests = $this->changeRequestRepository->findAll();
        $projects = $this->projectRepository->findAll();

        return new ListChangeRequestsModelView(
            changeRequests: $changeRequests->toArray(),
            projects: $projects->toArray(),
        );
    }
}
