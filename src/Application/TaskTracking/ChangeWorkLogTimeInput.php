<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для изменения времени записи рабочего времени.
 * Как использовать: передать экземпляр в use-case; поля workLogId, minutesSpent содержат идентификатор и новое время.
 */
final readonly class ChangeWorkLogTimeInput implements InputInterface
{
    public function __construct(
        public string $workLogId,
        public int $minutesSpent,
    ) {}
}
