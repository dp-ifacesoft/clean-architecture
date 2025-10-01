<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\ProjectManagement\ProjectId;

final class InMemoryChangeRequestFactory implements ChangeRequestFactoryInterface
{
    public function __construct(private readonly ChangeRequestRepositoryInterface $changeRequestRepository) {}

    public function create(string $id, string $projectId, string $title, string $description): ChangeRequest
    {
        return new ChangeRequest(id: new ChangeRequestId($id), projectId: new ProjectId($projectId), title: $title, description: $description);
    }
}
