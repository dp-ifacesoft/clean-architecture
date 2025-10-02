<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\ClientModelView;
use App\Application\ClientManagement\Interfaces\ClientPresenterInterface;
use App\Domain\ClientManagement\Client;

final readonly class ClientPresenter implements ClientPresenterInterface
{
    public function present(Client $client): ClientModelView
    {
        return new ClientModelView(
            id: $client->id->value,
            name: $client->name->value,
            active: $client->active,
        );
    }
}
