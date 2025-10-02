<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use RuntimeException;

final class RenameClientUseCase
{
    public function __construct(
        private readonly ClientRepositoryInterface $clientRepository,
        private readonly ClientManagerInterface $clientManager,
    ) {}

    public function execute(RenameClientInput $request): void
    {
        $client = $this->clientRepository->getById(
            id: new ClientId($request->clientId)
        );

        if (null === $client) {
            throw new RuntimeException('Client not found');
        }

        $this->clientManager->save(
            client: $client->rename($request->name)
        );
    }
}
