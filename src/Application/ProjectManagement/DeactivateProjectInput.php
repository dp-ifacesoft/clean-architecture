<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для деактивации проекта.
 * Как использовать: передать экземпляр в use-case; поле содержит идентификатор проекта.
 */
final readonly class DeactivateProjectInput implements InputInterface
{
    /**
     * Идентификатор проекта для деактивации.
     */
    public function __construct(
        public string $projectId,
    ) {}
}
