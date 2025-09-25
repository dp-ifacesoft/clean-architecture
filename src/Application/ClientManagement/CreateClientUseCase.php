<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\ClientManagement\Interfaces\ClientPresenterInterface;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;

final readonly class CreateClientUseCase
{
    public function __construct(
        private readonly ClientFactoryInterface $clientFactory,
        private readonly ClientManagerInterface $clientManager,
        private readonly ClientPresenterInterface $clientPresenter,
    ) {}

    /**
     * Создает клиента через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(CreateClientRequest $request): ClientModelView
    {
        $client = $this->clientFactory->create(name: $request->name);
        $client->save(manager: $this->clientManager);

        return $this->clientPresenter->present($client);
    }
}
