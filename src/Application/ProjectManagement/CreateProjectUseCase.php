<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use App\Domain\ProjectManagement\ProjectId;
use App\Domain\ProjectManagement\ProjectName;

final readonly class CreateProjectUseCase
{
    public function __construct(
        private readonly ProjectFactoryInterface $projectFactory,
        private readonly ProjectManagerInterface $projectManager,
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly ProjectPresenterInterface $projectPresenter,
    ) {}

    /**
     * Создает проект через фабрику и сохраняет его через менеджер.
     * Использование: передать DTO с идентификатором клиента и именем проекта, вернется модель представления.
     */
    public function execute(CreateProjectRequest $request): ProjectModelView
    {
        $id = new ProjectId($this->projectRepository->nextId());
        $clientId = new ClientId($request->clientId);
        $name = new ProjectName($request->name);

        $project = $this->projectFactory->create(id: $id, clientId: $clientId, name: $name);
        $this->projectManager->save($project);

        return $this->projectPresenter->present($project);
    }
}
