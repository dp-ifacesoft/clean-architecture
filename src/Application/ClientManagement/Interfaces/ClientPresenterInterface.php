<?php

declare(strict_types=1);

namespace App\Application\ClientManagement\Interfaces;

use App\Application\ClientManagement\ClientModelView;
use App\Domain\ClientManagement\ClientEntity;

interface ClientPresenterInterface
{
    public function present(ClientEntity $client): ClientModelView;
}
