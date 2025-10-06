<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;

/**
 * Юзкейс для получения списка клиентов.
 * Как использовать: выполнить для получения всех клиентов в системе.
 */
final readonly class ListClientsUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
    ) {}

    /**
     * Выполняет получение списка клиентов.
     *
     * @param ListClientsInput $input Входные данные для получения клиентов
     *
     * @return ListClientsModelView Модель представления со списком клиентов
     */
    public function execute(InputInterface $input): ListClientsModelView
    {
        return new ListClientsModelView(
            clients: $this->clientRepository
                ->findAll()
                ->toArray(),
        );
    }
}
