<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\ClientEntity;

interface ClientRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?ClientEntity;

    public function save(ClientEntity $client): void;
}
