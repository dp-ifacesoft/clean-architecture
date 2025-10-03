<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для создания задачи.
 * Как использовать: передать экземпляр в use-case; поля содержат данные задачи.
 */
final readonly class CreateTaskInput implements InputInterface
{
    /**
     * Данные для создания задачи.
     */
    public function __construct(
        /** Идентификатор CR, к которому относится задача. */
        public string $crId,
        /** Заголовок задачи. */
        public string $name,
        /** Идентификатор назначения роли исполнителя для задачи (может отсутствовать). */
        public ?string $roleAssignmentId = null,
    ) {}
}
