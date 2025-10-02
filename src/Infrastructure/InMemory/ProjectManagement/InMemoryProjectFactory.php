<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Project;

final class InMemoryProjectFactory implements ProjectFactoryInterface
{
    public function __construct() {}

    public function create(string $id, string $clientId, string $name): Project
    {
        return Project::create(id: $id, clientId: $clientId, name: $name);
    }
}
