<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\ChangeRequests\Interfaces\ChangeRequestPresenterInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use InvalidArgumentException;

/**
 * Use-case создания запроса на изменения (CR).
 * Как использовать: вызвать execute() с CreateChangeRequestInput и получить ChangeRequestModelView.
 */
final readonly class CreateChangeRequestUseCase implements QueryUseCaseInterface
{
    /**
     * Фабрика, менеджер, репозиторий и презентер запроса на изменения.
     */
    public function __construct(
        private ChangeRequestFactoryInterface $changeRequestFactory,
        private ChangeRequestManagerInterface $changeRequestManager,
        private ChangeRequestRepositoryInterface $changeRequestRepository,
        private ChangeRequestPresenterInterface $changeRequestPresenter,
    ) {}

    /**
     * Создает запрос на изменения через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с идентификатором проекта, названием и описанием, вернется модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateChangeRequestInput) {
            throw new InvalidArgumentException('Expected CreateChangeRequestInput.');
        }

        return $this->changeRequestPresenter->present(
            changeRequest: $this->changeRequestManager->save(
                changeRequest: $this->changeRequestFactory->create(
                    id: $this->changeRequestRepository->nextId(),
                    projectId: $input->projectId,
                    name: $input->name,
                    description: $input->description,
                )
            )
        );
    }
}
