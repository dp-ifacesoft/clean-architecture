<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\WorkLog;

interface WorkLogRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает запись о работе по идентификатору.
     * Только операции чтения (query). Для сохранения используйте WorkLogManagerInterface.
     */
    public function getById(string $id): ?WorkLog;
}
