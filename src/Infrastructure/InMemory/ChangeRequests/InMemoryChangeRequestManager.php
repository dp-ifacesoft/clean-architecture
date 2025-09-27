<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;

final class InMemoryChangeRequestManager implements ChangeRequestManagerInterface
{
    public function __construct(private readonly InMemoryChangeRequestRepository $changeRequestRepository)
    {
    }

    /**
     * Сохраняет CR в хранилище InMemory через конкретный репозиторий.
     */
    public function save(ChangeRequest $changeRequest): void
    {
        $this->changeRequestRepository->save($changeRequest);
    }
}
