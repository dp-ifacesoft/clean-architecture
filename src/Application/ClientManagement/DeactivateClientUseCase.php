<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Use-case деактивации клиента.
 * Как использовать: вызвать execute() с DeactivateClientRequest.
 */
final readonly class DeactivateClientUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ClientManagerInterface $clientManager,
    ) {}

    /**
     * Деактивирует клиента, если он существует, и сохраняет изменения.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof DeactivateClientInput) {
            throw new InvalidArgumentException('Expected DeactivateClientInput.');
        }

        $clientId = new ClientId($input->clientId);
        $client = $this->clientRepository->getById(
            id: $clientId
        );

        if (null === $client) {
            throw new RuntimeException('Client not found');
        }

        $this->clientManager->save(
            client: $client->deactivate()
        );
    }
}
