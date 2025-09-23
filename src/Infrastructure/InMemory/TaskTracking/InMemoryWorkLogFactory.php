<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;
use DateTimeImmutable;

final class InMemoryWorkLogFactory implements WorkLogFactoryInterface
{
    public function __construct(private readonly WorkLogRepositoryInterface $workLogRepository) {}

    public function create(string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description): WorkLogEntity
    {
        $id = $this->workLogRepository->nextId();

        return new WorkLogEntity(
            id: $id,
            taskId: $taskId,
            performerId: $performerId,
            date: $date,
            minutesSpent: $minutesSpent,
            description: $description,
        );
    }
}
