<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\ListClientsInput;
use App\Application\ClientManagement\ListClientsModelView;
use App\Application\ClientManagement\ListClientsUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clients', name: 'clients_index', methods: ['GET'])]
final readonly class ClientsIndexController
{
    public function __construct(
        private ListClientsUseCase $listClientsUseCase,
    ) {}

    public function __invoke(): ListClientsModelView
    {
        return $this->listClientsUseCase->execute(new ListClientsInput());
    }
}
