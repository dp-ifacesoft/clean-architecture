<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\ChangeRequestTitle;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\ProjectManagement\ProjectId;

final class InMemoryChangeRequestFactory implements ChangeRequestFactoryInterface
{
    public function __construct(private readonly ChangeRequestRepositoryInterface $changeRequestRepository) {}

    public function create(ChangeRequestId $id, ProjectId $projectId, ChangeRequestTitle $title, string $description): ChangeRequest
    {
        return new ChangeRequest(id: $id, projectId: $projectId, title: $title, description: $description);
    }
}
