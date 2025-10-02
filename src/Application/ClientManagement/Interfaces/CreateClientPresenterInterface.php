<?php

declare(strict_types=1);

namespace App\Application\ClientManagement\Interfaces;

use App\Application\ClientManagement\CreateClientModelView;
use App\Domain\ClientManagement\Client;

interface CreateClientPresenterInterface
{
    public function present(Client $client): CreateClientModelView;
}
