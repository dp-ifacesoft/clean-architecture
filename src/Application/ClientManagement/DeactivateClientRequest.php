<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос на деактивацию клиента.
 * Как использовать: передать в use-case идентификатор клиента.
 */
final readonly class DeactivateClientRequest implements InputInterface
{
    /**
     * Идентификатор клиента для деактивации.
     */
    public function __construct(
        public string $clientId,
    )
    {
    }
}
