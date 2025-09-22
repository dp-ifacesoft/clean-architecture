<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\Entities\ChangeRequest;

interface ChangeRequestRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?ChangeRequest;

    public function save(ChangeRequest $changeRequest): void;
}
