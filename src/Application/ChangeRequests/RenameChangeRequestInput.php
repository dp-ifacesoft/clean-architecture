<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для переименования запроса на изменения (CR).
 * Как использовать: передать экземпляр в use-case; поля содержат идентификатор CR и новое название.
 */
final readonly class RenameChangeRequestInput implements InputInterface
{
    /**
     * Идентификатор запроса на изменения для переименования.
     */
    public function __construct(
        public string $changeRequestId,
        /** Новое название запроса на изменения. */
        public string $name,
    ) {}
}
