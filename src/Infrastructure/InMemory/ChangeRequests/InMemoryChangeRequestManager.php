<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;

final class InMemoryChangeRequestManager implements ChangeRequestManagerInterface
{
    public function __construct() {}

    /**
     * Сохраняет CR в APCu с ключом `get_class($changeRequest) . '_' . $changeRequest->id->value`.
     */
    public function save(ChangeRequest $changeRequest): ChangeRequest
    {
        $key = $changeRequest::class . '_' . $changeRequest->id->value;
        $serialized = json_encode($changeRequest, \JSON_THROW_ON_ERROR);
        apcu_store($key, $serialized);

        return $changeRequest;
    }
}
