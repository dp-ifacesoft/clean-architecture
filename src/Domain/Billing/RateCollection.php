<?php

declare(strict_types=1);

namespace App\Domain\Billing;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Rate.
 * Реализует операции для работы со ставками.
 *
 * @extends Collection<Rate>
 */
final class RateCollection extends Collection
{
    /**
     * Добавляет ставку в коллекцию.
     * Как использовать: $collection->add($rate);.
     */
    public function add(Rate $rate): void
    {
        $this->addItem(item: $rate);
    }

    /**
     * Возвращает новую коллекцию, содержащую только активные ставки.
     */
    public function onlyActive(): self
    {
        return new self(array_values(array_filter(
            $this->items,
            static fn (object $r): bool => $r->active
        )));
    }
}
