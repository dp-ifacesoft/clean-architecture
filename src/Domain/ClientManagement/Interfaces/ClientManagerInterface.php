<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\Client;
use App\Domain\Common\Interfaces\ManagerInterface;

interface ClientManagerInterface extends ManagerInterface
{
    public function save(Client $client): Client;
}
