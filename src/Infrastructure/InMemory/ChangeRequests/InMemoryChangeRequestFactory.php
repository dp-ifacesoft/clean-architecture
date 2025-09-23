<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;

final class InMemoryChangeRequestFactory implements ChangeRequestFactoryInterface
{
    public function __construct(private readonly ChangeRequestRepositoryInterface $changeRequestRepository) {}

    public function create(string $projectId, string $title, string $description): ChangeRequestEntity
    {
        $id = $this->changeRequestRepository->nextId();

        return new ChangeRequestEntity(id: $id, projectId: $projectId, title: $title, description: $description);
    }
}
