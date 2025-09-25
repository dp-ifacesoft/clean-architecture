<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\TaskEntity;

interface TaskRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает задачу по идентификатору.
     * Только операции чтения (query). Для сохранения используйте TaskManagerInterface.
     */
    public function getById(string $id): ?TaskEntity;
}
