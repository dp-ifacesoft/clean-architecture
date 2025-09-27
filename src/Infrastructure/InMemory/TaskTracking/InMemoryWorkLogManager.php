<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\WorkLog;

final class InMemoryWorkLogManager implements WorkLogManagerInterface
{
    public function __construct(private readonly InMemoryWorkLogRepository $workLogRepository)
    {
    }

    /**
     * Сохраняет запись о работе в хранилище InMemory через конкретный репозиторий.
     */
    public function save(WorkLog $workLog): void
    {
        $this->workLogRepository->save($workLog);
    }
}
