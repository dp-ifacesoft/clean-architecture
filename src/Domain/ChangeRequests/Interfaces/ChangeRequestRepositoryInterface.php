<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestCollection;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface ChangeRequestRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает CR по идентификатору.
     * Только операции чтения (query). Для сохранения используйте ChangeRequestManagerInterface.
     */
    public function getById(string $id): ?ChangeRequest;

    /**
     * Возвращает все ChangeRequests.
     * Только операции чтения (query).
     */
    public function findAll(): ChangeRequestCollection;
}
