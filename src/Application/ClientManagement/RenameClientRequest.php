<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос на переименование клиента.
 * Как использовать: передать идентификатор клиента и новое имя.
 */
final readonly class RenameClientRequest implements InputInterface
{
    public function __construct(
        /** Идентификатор клиента. */
        public string $clientId,
        /** Новое имя клиента. */
        public string $name,
    )
    {
    }
}
