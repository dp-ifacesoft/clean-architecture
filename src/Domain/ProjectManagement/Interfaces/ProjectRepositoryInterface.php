<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\ProjectManagement\Project;
use App\Domain\ProjectManagement\ProjectCollection;

interface ProjectRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает проект по идентификатору.
     * Только операции чтения (query). Для сохранения используйте ProjectManagerInterface.
     */
    public function getById(string $id): ?Project;

    /**
     * Возвращает все проекты.
     * Только операции чтения (query).
     */
    public function findAll(): ProjectCollection;
}
