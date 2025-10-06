<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\Collection;

/**
 * Коллекция доменных сущностей Performer.
 *
 * @extends Collection<Performer>
 */
final class PerformerCollection extends Collection
{
    /**
     * Добавляет исполнителя в коллекцию.
     */
    public function add(Performer $performer): void
    {
        $this->addItem(item: $performer);
    }
}
