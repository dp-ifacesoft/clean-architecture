<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;

final class CreateChangeRequestUseCase
{
    public function __construct(
        private readonly ChangeRequestFactoryInterface $changeRequestFactory,
        private readonly ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    /**
     * Создает CR через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с id проекта, заголовком и описанием, вернется доменная сущность.
     */
    public function execute(CreateChangeRequestRequest $request): ChangeRequestEntity
    {
        $cr = $this->changeRequestFactory->create(
            projectId: $request->projectId,
            title: $request->title,
            description: $request->description,
        );
        $cr->save(manager: $this->changeRequestManager);

        return $cr;
    }
}
