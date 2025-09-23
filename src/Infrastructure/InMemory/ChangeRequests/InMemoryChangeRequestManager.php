<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;

final class InMemoryChangeRequestManager implements ChangeRequestManagerInterface
{
    public function __construct(private readonly ChangeRequestRepositoryInterface $changeRequestRepository) {}

    public function save(ChangeRequestEntity $changeRequest): void
    {
        $this->changeRequestRepository->save($changeRequest);
    }
}
