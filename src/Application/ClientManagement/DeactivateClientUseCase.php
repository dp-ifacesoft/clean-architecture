<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use RuntimeException;

final class DeactivateClientUseCase
{
    public function __construct(
        private readonly ClientRepositoryInterface $clientRepository,
        private readonly ClientManagerInterface $clientManager,
    ) {}

    public function execute(DeactivateClientRequest $request): void
    {
        $client = $this->clientRepository->getById($request->clientId);
        if (null === $client) {
            throw new RuntimeException('Client not found');
        }
        $client->deactivate();
        $client->save(manager: $this->clientManager);
    }
}
