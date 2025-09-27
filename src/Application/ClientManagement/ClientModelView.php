<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными клиента для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ClientModelView implements OutputInterface
{
    /**
     * Идентификатор клиента в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Имя клиента. */
        public string $name,
        /** Флаг активности клиента. */
        public bool   $active,
    )
    {
    }
}
