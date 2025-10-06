<?php

declare(strict_types=1);

namespace App\Application\IdentityAccess;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для создания исполнителя.
 * Как использовать: передать экземпляр в use-case; поле name содержит имя исполнителя.
 */
final readonly class CreatePerformerInput implements InputInterface
{
    /**
     * Имя исполнителя для создания.
     */
    public function __construct(
        public string $name,
    ) {}
}
