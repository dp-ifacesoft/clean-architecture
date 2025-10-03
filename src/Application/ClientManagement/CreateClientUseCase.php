<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\ClientManagement\Interfaces\CreateClientPresenterInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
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
        private ClientRepositoryInterface $clientRepository,
        private ClientFactoryInterface $clientFactory,
        private ClientManagerInterface $clientManager,
        private CreateClientPresenterInterface $createClientPresenter,
    ) {}

    /**
     * Создает клиента через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateClientInput) {
            throw new InvalidArgumentException('Expected CreateClientInput.');
        }

        return $this->createClientPresenter->present(
            client: $this->clientManager->save(
                client: $this->clientFactory->create(
                    id: $this->clientRepository->nextId(),
                    name: $input->name
                )
            )
        );
    }
}
