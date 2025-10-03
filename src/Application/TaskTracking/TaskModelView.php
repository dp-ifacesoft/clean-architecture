<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными задачи для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class TaskModelView implements OutputInterface
{
    /**
     * Идентификатор задачи в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Идентификатор CR, к которому относится задача. */
        public string $crId,
        /** Заголовок задачи. */
        public string $name,
        /** Идентификатор назначения роли исполнителя для задачи (может отсутствовать). */
        public ?string $roleAssignmentId,
    ) {}
}
