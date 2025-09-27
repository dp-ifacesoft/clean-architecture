<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use DateTimeImmutable;
use InvalidArgumentException;

final class WorkLog extends AggregateRoot
{
    private readonly string $taskId;
    private readonly string $performerId;
    private readonly DateTimeImmutable $date; // specific date of work
    private int $minutesSpent; // minutes spent in the day on the task
    private string $description;
    private bool $active;
    private ?WorkLogRepositoryInterface $workLogRepository = null;
    private ?WorkLogManagerInterface $workLogManager = null;

    private function __construct(
        string            $id,
        string            $taskId,
        string            $performerId,
        DateTimeImmutable $date,
        int               $minutesSpent,
        string            $description,
        bool              $active = true
    )
    {
        parent::__construct($id);
        $this->taskId = self::assertTaskId($taskId);
        $this->performerId = self::assertPerformerId($performerId);
        $this->date = $date;
        $this->changeTime($minutesSpent);
        $this->describe($description);
        $this->active = $active;
    }

    private static function assertTaskId(string $taskId): string
    {
        $taskId = trim($taskId);
        if ('' === $taskId) {
            throw new InvalidArgumentException('Task ID is required');
        }

        return $taskId;
    }

    private static function assertPerformerId(string $performerId): string
    {
        $performerId = trim($performerId);
        if ('' === $performerId) {
            throw new InvalidArgumentException('Performer ID is required');
        }

        return $performerId;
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

    /**
     * Создает новый экземпляр записи работы с внедрением зависимостей.
     * Используется для создания записи времени с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                      $taskId,
        string                      $performerId,
        DateTimeImmutable           $date,
        int                         $minutesSpent,
        string                      $description,
        ?WorkLogRepositoryInterface $workLogRepository = null,
        ?WorkLogManagerInterface    $workLogManager = null,
    ): self
    {
        $workLog = new self(
            id: uniqid('worklog_', true),
            taskId: $taskId,
            performerId: $performerId,
            date: $date,
            minutesSpent: $minutesSpent,
            description: $description
        );
        $workLog->setWorkLogRepository($workLogRepository);
        $workLog->setWorkLogManager($workLogManager);

        return $workLog;
    }

    private function setWorkLogRepository(?WorkLogRepositoryInterface $workLogRepository): void
    {
        $this->workLogRepository = $workLogRepository;
    }

    private function setWorkLogManager(?WorkLogManagerInterface $workLogManager): void
    {
        $this->workLogManager = $workLogManager;
    }

    public function getTaskId(): string
    {
        return $this->taskId;
    }

    public function getPerformerId(): string
    {
        return $this->performerId;
    }

    public function getDate(): DateTimeImmutable
    {
        return $this->date;
    }

    public function getMinutesSpent(): int
    {
        return $this->minutesSpent;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    // Accessors required by tests (compatibility layer)

    public function isActive(): bool
    {
        return $this->active;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(WorkLogManagerInterface $manager): void
    {
        $manager->save($this);
    }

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
