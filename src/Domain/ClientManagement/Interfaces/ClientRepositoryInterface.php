<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\ClientEntity;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface ClientRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?ClientEntity;

    public function save(ClientEntity $client): void;
}
