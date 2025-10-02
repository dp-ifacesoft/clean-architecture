<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Task.
 *
 * @extends Collection<Task>
 */
final class TaskCollection extends Collection
{
    /**
     * Добавляет задачу в коллекцию.
     */
    public function add(Task $task): void
    {
        $this->addItem(item: $task);
    }
}
