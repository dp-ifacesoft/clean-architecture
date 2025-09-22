<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\Entities\Client;

interface ClientRepositoryInterface
{
    public function nextId(): string;

    public function getById(string $id): ?Client;

    public function save(Client $client): void;
}
