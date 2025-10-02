<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;

final class CreateChangeRequestUseCase
{
    public function __construct(
        private readonly ChangeRequestFactoryInterface $changeRequestFactory,
        private readonly ChangeRequestManagerInterface $changeRequestManager,
        private readonly ChangeRequestRepositoryInterface $changeRequestRepository,
    ) {}

    /**
     * Создает CR через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с id проекта, заголовком и описанием, вернется доменная сущность.
     */
    public function execute(CreateChangeRequestRequest $request): ChangeRequest
    {
        $crId = $this->changeRequestRepository->nextId();
        $cr = $this->changeRequestFactory->create(
            id: $crId,
            projectId: $request->id,
            name: $request->name,
            description: $request->description,
        );
        $this->changeRequestManager->save(changeRequest: $cr);

        return $cr;
    }
}
