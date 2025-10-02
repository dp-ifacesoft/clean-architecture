<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\WorkLog;

final class InMemoryWorkLogManager implements WorkLogManagerInterface
{
    public function __construct() {}

    /**
     * Сохраняет запись о работе в APCu с ключом `get_class($workLog) . '_' . $workLog->id->value`.
     */
    public function save(WorkLog $workLog): WorkLog
    {
        $key = $workLog::class . '_' . $workLog->id->value;
        $serialized = json_encode($workLog, \JSON_THROW_ON_ERROR);
        apcu_store($key, $serialized);

        return $workLog;
    }
}
