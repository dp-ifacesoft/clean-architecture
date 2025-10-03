<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для назначения задачи.
 * Как использовать: передать экземпляр в use-case; поля taskId, roleAssignmentId содержат идентификаторы.
 */
final readonly class AssignTaskInput implements InputInterface
{
    public function __construct(
        public string $taskId,
        public ?string $roleAssignmentId,
    ) {}
}
