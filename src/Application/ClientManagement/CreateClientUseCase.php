<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Domain\ClientManagement\Entities\Client;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;

final class CreateClientUseCase
{
    public function __construct(
        private readonly ClientFactoryInterface $clientFactory,
        private readonly ClientManagerInterface $clientManager,
    ) {}

    public function execute(CreateClientRequest $request): Client
    {
        $client = Client::create(factory: $this->clientFactory, name: $request->name);
        $client->save(manager: $this->clientManager);

        return $client;
    }
}
