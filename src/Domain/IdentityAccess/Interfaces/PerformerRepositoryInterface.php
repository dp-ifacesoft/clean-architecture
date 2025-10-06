<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\IdentityAccess\Performer;
use App\Domain\IdentityAccess\PerformerCollection;

interface PerformerRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?Performer;

    /**
     * Возвращает все Performers.
     * Только операции чтения (query).
     */
    public function findAll(): PerformerCollection;
}
