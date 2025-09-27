<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

final readonly class DescribeWorkLogRequest
{
    public function __construct(
        public string $workLogId,
        public string $description,
    )
    {
    }
}
