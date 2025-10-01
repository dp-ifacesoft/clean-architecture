<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\PerformerId;
use DateTimeImmutable;
use InvalidArgumentException;

final readonly class WorkLog extends AggregateRoot
{
    public TaskId $taskId;
    public PerformerId $performerId;
    public DateTimeImmutable $date; // specific date of work
    public int $minutesSpent; // minutes spent in the day on the task
    public string $description;
    public bool $active;

    public function __construct(
        WorkLogId $id,
        TaskId $taskId,
        PerformerId $performerId,
        DateTimeImmutable $date,
        int $minutesSpent,
        string $description,
        bool $active = true
    ) {
        parent::__construct($id);
        $this->taskId = $taskId;
        $this->performerId = $performerId;
        $this->date = $date;
        $this->changeTime($minutesSpent);
        $this->describe($description);
        $this->active = $active;
    }

    public function changeTime(int $minutesSpent): void
    {
        if ($minutesSpent <= 0) {
            throw new InvalidArgumentException('Minutes must be positive');
        }
        $this->minutesSpent = $minutesSpent;
    }

    public function describe(string $description): void
    {
        $this->description = trim($description);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }
}
