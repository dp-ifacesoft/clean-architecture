<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ProjectManagement;

use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Project;

final class InMemoryProjectManager implements ProjectManagerInterface
{
    public function __construct() {}

    /**
     * Сохраняет проект в APCu с ключом `get_class($project) . '_' . $project->id->value`.
     */
    public function save(Project $project): Project
    {
        $key = $project::class . '_' . $project->id->value;
        $serialized = json_encode($project, \JSON_THROW_ON_ERROR);
        apcu_store($key, $serialized);

        return $project;
    }
}
