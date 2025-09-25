<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\TaskEntity;

interface TaskRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?TaskEntity;

    public function save(TaskEntity $task): void;
}
