<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\Task;

interface TaskRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?Task;

    public function save(Task $task): void;
}
