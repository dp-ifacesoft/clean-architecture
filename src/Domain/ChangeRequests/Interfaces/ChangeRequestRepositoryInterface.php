<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface ChangeRequestRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?ChangeRequestEntity;

    public function save(ChangeRequestEntity $changeRequest): void;
}
