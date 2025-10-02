<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Project.
 *
 * @extends Collection<Project>
 */
final class ProjectCollection extends Collection
{
    /**
     * Добавляет проект в коллекцию.
     */
    public function add(Project $project): void
    {
        $this->addItem(item: $project);
    }

    /**
     * Возвращает новую коллекцию только активных проектов.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $p): bool => $p->active
        )));
    }
}
