<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\ClientName;
use App\Domain\Common\Interfaces\FactoryInterface;

interface ClientFactoryInterface extends FactoryInterface
{
    public function create(ClientId $id, ClientName $name): Client;
}
