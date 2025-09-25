<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;

interface WorkLogRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает запись о работе по идентификатору.
     * Только операции чтения (query). Для сохранения используйте WorkLogManagerInterface.
     */
    public function getById(string $id): ?WorkLogEntity;
}
