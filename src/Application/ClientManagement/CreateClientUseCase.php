<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\ClientManagement\Interfaces\ClientPresenterInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\ClientName;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use InvalidArgumentException;

/**
 * Use-case создания клиента.
 * Как использовать: вызвать execute() с CreateClientRequest и получить ClientModelView.
 */
final readonly class CreateClientUseCase implements QueryUseCaseInterface
{
    /**
     * Фабрика, менеджер и презентер клиента.
     */
    public function __construct(
        private readonly ClientFactoryInterface $clientFactory,
        private readonly ClientManagerInterface $clientManager,
        private readonly ClientPresenterInterface $clientPresenter,
    ) {}

    /**
     * Создает клиента через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateClientRequest) {
            throw new InvalidArgumentException('Expected CreateClientRequest.');
        }

        $clientId = new ClientId(uniqid('client_', true));
        $clientName = new ClientName($input->name);
        $client = $this->clientFactory->create(id: $clientId, name: $clientName);
        $this->clientManager->save(client: $client);

        return $this->clientPresenter->present($client);
    }
}
