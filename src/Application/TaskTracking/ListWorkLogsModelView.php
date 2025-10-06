<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными списка записей о работе для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListWorkLogsModelView implements OutputInterface
{
    /**
     * @param WorkLogModelView[]           $workLogs   Список записей о работе
     * @param array<array<string, string>> $tasks      Список задач
     * @param array<array<string, string>> $performers Список исполнителей
     * @param null|string                  $error      Сообщение об ошибке
     * @param null|string                  $success    Сообщение об успехе
     */
    public function __construct(
        public array $workLogs,
        public array $tasks,
        public array $performers,
        public ?string $error = null,
        public ?string $success = null,
    ) {}
}
