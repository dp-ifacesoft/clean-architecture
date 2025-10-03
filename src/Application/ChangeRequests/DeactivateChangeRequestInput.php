<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для деактивации запроса на изменение.
 * Как использовать: передать экземпляр в use-case; поле changeRequestId содержит идентификатор.
 */
final readonly class DeactivateChangeRequestInput implements InputInterface
{
    public function __construct(
        public string $changeRequestId,
    ) {}
}
