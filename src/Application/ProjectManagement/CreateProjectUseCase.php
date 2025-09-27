<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;

final readonly class CreateProjectUseCase
{
    public function __construct(
        private readonly ProjectFactoryInterface   $projectFactory,
        private readonly ProjectManagerInterface   $projectManager,
        private readonly ProjectPresenterInterface $projectPresenter,
    )
    {
    }

    /**
     * Создает проект через фабрику и сохраняет его через менеджер.
     * Использование: передать DTO с идентификатором клиента и именем проекта, вернется модель представления.
     */
    public function execute(CreateProjectRequest $request): ProjectModelView
    {
        $project = $this->projectFactory->create(clientId: $request->clientId, name: $request->name);
        $project->save(manager: $this->projectManager);

        return $this->projectPresenter->present($project);
    }
}
