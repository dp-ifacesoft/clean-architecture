<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

final readonly class DeactivateChangeRequestRequest
{
    public function __construct(
        public string $changeRequestId,
    )
    {
    }
}
