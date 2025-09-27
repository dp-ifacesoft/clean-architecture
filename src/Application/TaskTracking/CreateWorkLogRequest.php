<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use DateTimeImmutable;

final readonly class CreateWorkLogRequest
{
    public function __construct(
        public string            $taskId,
        public string            $performerId,
        public DateTimeImmutable $date,
        public int               $minutesSpent,
        public string            $description,
    )
    {
    }
}
