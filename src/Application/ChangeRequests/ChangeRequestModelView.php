<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными запроса на изменения для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ChangeRequestModelView implements OutputInterface
{
    /**
     * Идентификатор запроса на изменения в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Идентификатор проекта. */
        public string $projectId,
        /** Название запроса на изменения. */
        public string $name,
        /** Описание запроса на изменения. */
        public string $description,
        /** Флаг активности запроса на изменения. */
        public bool $active,
    ) {}
}
