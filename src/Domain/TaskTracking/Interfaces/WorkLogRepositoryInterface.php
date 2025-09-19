<?php

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\TaskTracking\Entities\WorkLog;

interface WorkLogRepositoryInterface
{
    public function nextId(): string;
    public function getById(string $id): ?WorkLog;
    public function save(WorkLog $workLog): void;
}
