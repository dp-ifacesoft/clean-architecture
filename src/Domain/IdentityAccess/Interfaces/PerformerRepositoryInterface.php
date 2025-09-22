<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Interfaces;

use App\Domain\IdentityAccess\Entities\Performer;

interface PerformerRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?Performer;

    public function save(Performer $performer): void;
}
