<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;

final readonly class CreateProjectUseCase
{
    public function __construct(
        private ProjectFactoryInterface $projectFactory,
        private ProjectManagerInterface $projectManager,
        private ProjectRepositoryInterface $projectRepository,
        private ProjectPresenterInterface $projectPresenter,
    ) {}

    /**
     * Создает проект через фабрику и сохраняет его через менеджер.
     * Использование: передать DTO с идентификатором клиента и именем проекта, вернется модель представления.
     */
    public function execute(CreateProjectRequest $request): ProjectModelView
    {
        return $this->projectPresenter->present(
            project: $this->projectManager->save(
                project: $this->projectFactory->create(
                    id: $this->projectRepository->nextId(),
                    clientId: $request->clientId,
                    name: $request->name
                )
            )
        );
    }
}
