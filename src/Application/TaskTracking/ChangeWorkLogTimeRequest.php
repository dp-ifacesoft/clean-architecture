<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class ChangeWorkLogTimeRequest
{
    public function __construct(
        public string $workLogId,
        public int    $minutesSpent,
    )
    {
    }
}
