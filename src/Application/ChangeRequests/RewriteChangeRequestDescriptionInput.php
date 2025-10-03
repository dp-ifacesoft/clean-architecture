<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для перезаписи описания запроса на изменение.
 * Как использовать: передать экземпляр в use-case; поля changeRequestId, description содержат идентификатор и новое описание.
 */
final readonly class RewriteChangeRequestDescriptionInput implements InputInterface
{
    public function __construct(
        public string $changeRequestId,
        public string $description,
    ) {}
}
