<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use App\Domain\ProjectManagement\Project;
use App\Domain\ProjectManagement\ProjectCollection;

final class InMemoryProjectRepository implements ProjectRepositoryInterface
{
    /** @var array<string, Project> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?Project
    {
        return $this->items[$id] ?? null;
    }

    public function save(Project $project): void
    {
        $this->items[$project->id->value] = $project;
    }

    public function findAll(): ProjectCollection
    {
        return new ProjectCollection(array_values($this->items));
    }
}
