<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\ClientManagement\Interfaces\ClientPresenterInterface;
use App\Domain\ClientManagement\ClientEntity;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;

final readonly class CreateClientUseCase
{
    public function __construct(
        private readonly ClientFactoryInterface $clientFactory,
        private readonly ClientManagerInterface $clientManager,
        private readonly ClientPresenterInterface $clientPresenter,
    ) {}

    public function execute(CreateClientRequest $request): ClientModelView
    {
        $client = ClientEntity::create(factory: $this->clientFactory, name: $request->name);
        $client->save(manager: $this->clientManager);

        return $this->clientPresenter->present($client);
    }
}
