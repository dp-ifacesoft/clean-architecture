<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для создания клиента.
 * Как использовать: передать экземпляр в use-case; поле name содержит имя клиента.
 */
final readonly class CreateClientRequest implements InputInterface
{
    /**
     * Имя клиента для создания.
     */
    public function __construct(
        public string $name,
    )
    {
    }
}
