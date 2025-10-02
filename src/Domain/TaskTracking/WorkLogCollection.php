<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей WorkLog.
 *
 * @extends Collection<WorkLog>
 */
final class WorkLogCollection extends Collection
{
    /**
     * Добавляет запись о работе в коллекцию.
     */
    public function add(WorkLog $workLog): void
    {
        $this->addItem(item: $workLog);
    }

    /**
     * Возвращает новую коллекцию только активных записей.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $wl): bool => $wl->active
        )));
    }
}
