<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\WorkLogEntity;

final class InMemoryWorkLogManager implements WorkLogManagerInterface
{
    public function __construct(private readonly InMemoryWorkLogRepository $workLogRepository) {}

    /**
     * Сохраняет запись о работе в хранилище InMemory через конкретный репозиторий.
     */
    public function save(WorkLogEntity $workLog): void
    {
        $this->workLogRepository->save($workLog);
    }
}
