<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;

final class InMemoryWorkLogRepository implements WorkLogRepositoryInterface
{
    /** @var array<string, WorkLogEntity> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?WorkLogEntity
    {
        return $this->items[$id] ?? null;
    }

    public function save(WorkLogEntity $workLog): void
    {
        $this->items[$workLog->id()] = $workLog;
    }
}
