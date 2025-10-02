<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей ChangeRequest.
 *
 * @extends Collection<ChangeRequest>
 */
final class ChangeRequestCollection extends Collection
{
    /**
     * Добавляет CR в коллекцию.
     */
    public function add(ChangeRequest $changeRequest): void
    {
        $this->addItem(item: $changeRequest);
    }

    /**
     * Возвращает новую коллекцию только активных CR.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $cr): bool => $cr->active
        )));
    }
}
