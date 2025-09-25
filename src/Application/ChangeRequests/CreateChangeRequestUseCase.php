<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;

final class CreateChangeRequestUseCase
{
    public function __construct(
        private readonly ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    public function execute(CreateChangeRequestRequest $request): ChangeRequestEntity
    {
        $cr = ChangeRequestEntity::create(projectId: $request->projectId, title: $request->title, description: $request->description);
        $cr->save(manager: $this->changeRequestManager);

        return $cr;
    }
}
