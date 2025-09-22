<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Entities\WorkLog;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;

final class InMemoryWorkLogRepository implements WorkLogRepositoryInterface
{
    /** @var array<string, WorkLog> */
    private array $items = [];

    public function nextId(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function getById(string $id): ?WorkLog
    {
        return $this->items[$id] ?? null;
    }

    public function save(WorkLog $workLog): void
    {
        $this->items[$workLog->id()] = $workLog;
    }
}
