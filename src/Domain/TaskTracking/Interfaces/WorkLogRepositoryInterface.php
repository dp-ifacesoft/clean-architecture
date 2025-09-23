<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\WorkLogEntity;

interface WorkLogRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?WorkLogEntity;

    public function save(WorkLogEntity $workLog): void;
}
