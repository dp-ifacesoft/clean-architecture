<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\DeactivateClientInput;
use App\Application\ClientManagement\DeactivateClientUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clients/deactivate', name: 'clients_deactivate', methods: ['POST'])]
final readonly class DeactivateClientController
{
    public function __construct(
        private DeactivateClientUseCase $deactivateClientUseCase,
    ) {}

    public function __invoke(DeactivateClientInput $input): void
    {
        $this->deactivateClientUseCase->execute($input);
    }
}
