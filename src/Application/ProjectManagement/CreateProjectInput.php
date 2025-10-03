<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для создания проекта.
 * Как использовать: передать экземпляр в use-case; поля содержат идентификатор клиента и имя проекта.
 */
final readonly class CreateProjectInput implements InputInterface
{
    /**
     * Идентификатор клиента для проекта.
     */
    public function __construct(
        public string $clientId,
        /** Имя проекта для создания. */
        public string $name,
    ) {}
}
