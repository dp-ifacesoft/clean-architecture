<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\ClientModelView;
use App\Application\ClientManagement\Interfaces\ClientPresenterInterface;
use App\Domain\ClientManagement\ClientEntity;

final readonly class ClientPresenter implements ClientPresenterInterface
{
    public function present(ClientEntity $client): ClientModelView
    {
        return new ClientModelView(
            id: $client->id(),
            name: $client->getName(),
            active: $client->isActive(),
        );
    }
}
