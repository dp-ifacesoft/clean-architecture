<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для переименования проекта.
 * Как использовать: передать экземпляр в use-case; поля содержат идентификатор проекта и новое имя.
 */
final readonly class RenameProjectInput implements InputInterface
{
    /**
     * Идентификатор проекта для переименования.
     */
    public function __construct(
        public string $projectId,
        /** Новое имя проекта. */
        public string $name,
    ) {}
}
