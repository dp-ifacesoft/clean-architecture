<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\TaskCollection;

interface TaskRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает задачу по идентификатору.
     * Только операции чтения (query). Для сохранения используйте TaskManagerInterface.
     */
    public function getById(string $id): ?Task;

    /**
     * Возвращает все задачи.
     * Только операции чтения (query).
     */
    public function findAll(): TaskCollection;
}
