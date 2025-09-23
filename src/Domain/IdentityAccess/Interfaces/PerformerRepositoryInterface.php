<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\PerformerEntity;

interface PerformerRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?PerformerEntity;

    public function save(PerformerEntity $performer): void;
}
