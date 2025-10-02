<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\CreateClientModelView;
use App\Application\ClientManagement\Interfaces\CreateClientPresenterInterface;
use App\Domain\ClientManagement\Client;

final readonly class CreateClientPresenter implements CreateClientPresenterInterface
{
    public function present(Client $client): CreateClientModelView
    {
        return new CreateClientModelView(
            id: $client->id->value,
            name: $client->name->value,
            active: $client->active,
        );
    }
}
