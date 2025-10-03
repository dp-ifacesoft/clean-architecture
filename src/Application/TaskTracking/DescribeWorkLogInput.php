<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для описания записи рабочего времени.
 * Как использовать: передать экземпляр в use-case; поля workLogId, description содержат идентификатор и описание.
 */
final readonly class DescribeWorkLogInput implements InputInterface
{
    public function __construct(
        public string $workLogId,
        public string $description,
    ) {}
}
