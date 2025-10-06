<?php

declare(strict_types=1);

namespace App\Application\IdentityAccess;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными исполнителя для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class CreatePerformerModelView implements OutputInterface
{
    /**
     * Идентификатор исполнителя в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Имя исполнителя. */
        public string $name,
        /** Флаг активности исполнителя. */
        public bool $active,
    ) {}
}
