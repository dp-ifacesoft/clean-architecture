<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для создания запроса на изменения (CR).
 * Как использовать: передать экземпляр в use-case; поля содержат идентификатор проекта, название и описание CR.
 */
final readonly class CreateChangeRequestInput implements InputInterface
{
    /**
     * Идентификатор проекта для CR.
     */
    public function __construct(
        public string $projectId,
        /** Название запроса на изменения. */
        public string $name,
        /** Описание запроса на изменения. */
        public string $description,
    ) {}
}
