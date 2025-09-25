<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\ProjectManagement\ProjectEntity;

interface ProjectRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает проект по идентификатору.
     * Только операции чтения (query). Для сохранения используйте ProjectManagerInterface.
     */
    public function getById(string $id): ?ProjectEntity;
}
