<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Application\ProjectManagement\Interfaces\ProjectPresenterInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use InvalidArgumentException;

/**
 * Use-case создания проекта.
 * Как использовать: вызвать execute() с CreateProjectInput и получить ProjectModelView.
 */
final readonly class CreateProjectUseCase implements QueryUseCaseInterface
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
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateProjectInput) {
            throw new InvalidArgumentException('Expected CreateProjectInput.');
        }

        return $this->projectPresenter->present(
            project: $this->projectManager->save(
                project: $this->projectFactory->create(
                    id: $this->projectRepository->nextId(),
                    clientId: $input->clientId,
                    name: $input->name
                )
            )
        );
    }
}
