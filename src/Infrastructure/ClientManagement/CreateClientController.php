<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\CreateClientInput;
use App\Application\ClientManagement\CreateClientModelView;
use App\Application\ClientManagement\CreateClientUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clients/create', name: 'clients_create', methods: ['POST'])]
final readonly class CreateClientController
{
    public function __construct(
        private CreateClientUseCase $createClientUseCase,
    ) {}

    public function __invoke(CreateClientInput $input): CreateClientModelView
    {
        return $this->createClientUseCase->execute(
            input: $input
        );
    }
}
