<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;
use DateTimeImmutable;

/**
 * DTO-запрос для создания записи рабочего времени.
 * Как использовать: передать экземпляр в use-case; поля taskId, performerId, date, minutesSpent, description содержат данные.
 */
final readonly class CreateWorkLogInput implements InputInterface
{
    public function __construct(
        public string $taskId,
        public string $performerId,
        public DateTimeImmutable $date,
        public int $minutesSpent,
        public string $description,
    ) {}
}
