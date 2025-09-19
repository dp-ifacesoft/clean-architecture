<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;

final class WorkLog extends AggregateRoot
{
    public readonly string $taskId;
    public readonly string $performerId;
    public readonly \DateTimeImmutable $date; // specific date of work
    public int $minutesSpent; // minutes spent in the day on the task
    public string $description;

    public function __construct(
        string $id,
        string $taskId,
        string $performerId,
        \DateTimeImmutable $date,
        int $minutesSpent,
        string $description
    ) {
        parent::__construct($id);
        $this->taskId      = self::assertTaskId($taskId);
        $this->performerId = self::assertPerformerId($performerId);
        $this->date        = $date;
        $this->changeTime($minutesSpent);
        $this->describe($description);
    }

    private static function assertTaskId(string $taskId): string
    {
        $taskId = trim($taskId);
        if ($taskId === '') {
            throw new \InvalidArgumentException('Task ID is required');
        }
        return $taskId;
    }

    private static function assertPerformerId(string $performerId): string
    {
        $performerId = trim($performerId);
        if ($performerId === '') {
            throw new \InvalidArgumentException('Performer ID is required');
        }
        return $performerId;
    }

    public function changeTime(int $minutesSpent): void
    {
        if ($minutesSpent <= 0) {
            throw new \InvalidArgumentException('Minutes must be positive');
        }
        $this->minutesSpent = $minutesSpent;
    }

    public function describe(string $description): void
    {
        $this->description = trim($description);
    }

    // Accessors required by tests (compatibility layer)
    public function taskId(): string
    {
        return $this->taskId;
    }
    public function performerId(): string
    {
        return $this->performerId;
    }
    public function minutesSpent(): int
    {
        return $this->minutesSpent;
    }
    public function description(): string
    {
        return $this->description;
    }
}
