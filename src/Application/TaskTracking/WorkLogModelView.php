<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными записи о работе для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class WorkLogModelView implements OutputInterface
{
    /**
     * Идентификатор записи о работе в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Идентификатор задачи, к которой относится запись. */
        public string $taskId,
        /** Идентификатор исполнителя. */
        public string $performerId,
        /** Дата выполнения работы. */
        public string $date,
        /** Затраченное время в минутах. */
        public int $minutesSpent,
        /** Описание выполненной работы. */
        public string $description,
    ) {}
}
