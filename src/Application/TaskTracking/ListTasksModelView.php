<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными списка задач для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListTasksModelView implements OutputInterface
{
    /**
     * @param TaskModelView[]              $tasks          Список задач
     * @param array<array<string, string>> $changeRequests Список запросов на изменения
     * @param null|string                  $error          Сообщение об ошибке
     * @param null|string                  $success        Сообщение об успехе
     */
    public function __construct(
        public array $tasks,
        public array $changeRequests,
        public ?string $error = null,
        public ?string $success = null,
    ) {}
}
