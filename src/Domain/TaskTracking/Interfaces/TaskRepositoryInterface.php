<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\TaskEntity;

interface TaskRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?TaskEntity;

    public function save(TaskEntity $task): void;
}
