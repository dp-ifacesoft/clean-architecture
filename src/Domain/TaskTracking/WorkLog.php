<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\PerformerId;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Сущность Записи о работе (WorkLog).
 * Фиксирует время, потраченное исполнителем на задачу в конкретную дату.
 */
final readonly class WorkLog extends AggregateRoot
{
    private function __construct(
        WorkLogId $id,

        /** @param TaskId $taskId Идентификатор задачи. */
        public TaskId $taskId,

        /** @param PerformerId $performerId Идентификатор исполнителя. */
        public PerformerId $performerId,

        /** @param DateTimeImmutable $date Дата выполнения работ. */
        public DateTimeImmutable $date,

        /** @param int $minutesSpent Затраченное время в минутах. */
        public int $minutesSpent,

        /** @param WorkLogDescription $description Описание выполненной работы. */
        public WorkLogDescription $description,

        /** @param bool $active Признак активности записи. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает новую запись о работе.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $workLog = WorkLog::create(id: 'worklog_123', taskId: 'task_456', performerId: 'performer_789', date: $date, minutesSpent: 120, description: 'Implemented feature');.
     */
    public static function create(string $id, string $taskId, string $performerId, DateTimeImmutable $date, int $minutesSpent, string $description, bool $active = true): self
    {
        return new self(
            id: new WorkLogId($id),
            taskId: new TaskId($taskId),
            performerId: new PerformerId($performerId),
            date: $date,
            minutesSpent: $minutesSpent,
            description: new WorkLogDescription($description),
            active: $active
        );
    }

    /**
     * Изменяет количество затраченных минут (должно быть положительным).
     * Возвращает новый экземпляр записи с измененным временем.
     * Как использовать: $newWorkLog = $workLog->changeTime(120);.
     */
    public function changeTime(int $minutesSpent): self
    {
        if ($minutesSpent <= 0) {
            throw new InvalidArgumentException('Minutes must be positive');
        }

        return self::create(
            id: $this->id->value,
            taskId: $this->taskId->value,
            performerId: $this->performerId->value,
            date: $this->date,
            minutesSpent: $minutesSpent,
            description: $this->description->value,
            active: $this->active
        );
    }

    /**
     * Обновляет описание выполненной работы.
     * Возвращает новый экземпляр записи с измененным описанием.
     * Как использовать: $newWorkLog = $workLog->describe('Новое описание');.
     */
    public function describe(string $description): self
    {
        return self::create(
            id: $this->id->value,
            taskId: $this->taskId->value,
            performerId: $this->performerId->value,
            date: $this->date,
            minutesSpent: $this->minutesSpent,
            description: $description,
            active: $this->active
        );
    }

    /**
     * Деактивирует запись.
     * Возвращает новый экземпляр записи с флагом неактивности.
     * Как использовать: $newWorkLog = $workLog->deactivate();.
     */
    public function deactivate(): self
    {
        return self::create(
            id: $this->id->value,
            taskId: $this->taskId->value,
            performerId: $this->performerId->value,
            date: $this->date,
            minutesSpent: $this->minutesSpent,
            description: $this->description->value,
            active: false
        );
    }

    /**
     * Активирует запись.
     * Возвращает новый экземпляр записи с флагом активности.
     * Как использовать: $newWorkLog = $workLog->activate();.
     */
    public function activate(): self
    {
        return self::create(
            id: $this->id->value,
            taskId: $this->taskId->value,
            performerId: $this->performerId->value,
            date: $this->date,
            minutesSpent: $this->minutesSpent,
            description: $this->description->value,
            active: true
        );
    }
}
