<?php

declare(strict_types=1);

namespace App\Infrastructure\InMemory\TaskTracking;

use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Task;

final class InMemoryTaskManager implements TaskManagerInterface
{
    public function __construct() {}

    /**
     * Сохраняет задачу в APCu с ключом `get_class($task) . '_' . $task->id->value`.
     */
    public function save(Task $task): Task
    {
        $key = $task::class . '_' . $task->id->value;
        $serialized = json_encode($task, \JSON_THROW_ON_ERROR);
        apcu_store($key, $serialized);

        return $task;
    }
}
