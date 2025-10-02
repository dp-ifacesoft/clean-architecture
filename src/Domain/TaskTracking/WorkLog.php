<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;
use App\Domain\IdentityAccess\PerformerId;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Сущность Записи о работе (WorkLog).
 * Фиксирует время, потраченное исполнителем на задачу в конкретную дату.
 */
final readonly class WorkLog extends AggregateRoot
{
    public function __construct(
        Identifier $id,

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
     * Изменяет количество затраченных минут (должно быть положительным).
     * Возвращает новый экземпляр записи с измененным временем.
     * Как использовать: $newWorkLog = $workLog->changeTime(120);.
     */
    public function changeTime(int $minutesSpent): self
    {
        if ($minutesSpent <= 0) {
            throw new InvalidArgumentException('Minutes must be positive');
        }

        return new self(
            id: $this->id,
            taskId: $this->taskId,
            performerId: $this->performerId,
            date: $this->date,
            minutesSpent: $minutesSpent,
            description: $this->description,
            active: $this->active
        );
    }

    /**
     * Обновляет описание выполненной работы.
     * Возвращает новый экземпляр записи с измененным описанием.
     * Как использовать: $newWorkLog = $workLog->describe(new WorkLogDescription('Новое описание'));.
     */
    public function describe(WorkLogDescription $description): self
    {
        return new self(
            id: $this->id,
            taskId: $this->taskId,
            performerId: $this->performerId,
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
        return new self(
            id: $this->id,
            taskId: $this->taskId,
            performerId: $this->performerId,
            date: $this->date,
            minutesSpent: $this->minutesSpent,
            description: $this->description,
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
        return new self(
            id: $this->id,
            taskId: $this->taskId,
            performerId: $this->performerId,
            date: $this->date,
            minutesSpent: $this->minutesSpent,
            description: $this->description,
            active: true
        );
    }
}
