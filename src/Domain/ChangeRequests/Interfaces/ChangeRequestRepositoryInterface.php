<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestEntity;

interface ChangeRequestRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?ChangeRequestEntity;

    public function save(ChangeRequestEntity $changeRequest): void;
}
