<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;

final class InMemoryChangeRequestFactory implements ChangeRequestFactoryInterface
{
    public function __construct() {}

    public function create(string $id, string $projectId, string $name, string $description): ChangeRequest
    {
        return ChangeRequest::create(id: $id, projectId: $projectId, name: $name, description: $description);
    }
}
