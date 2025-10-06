<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\RenameClientInput;
use App\Application\ClientManagement\RenameClientUseCase;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/clients/rename', name: 'clients_rename', methods: ['POST'])]
final readonly class RenameClientController
{
    public function __construct(
        private RenameClientUseCase $renameClientUseCase,
    ) {}

    public function __invoke(RenameClientInput $input): void
    {
        $this->renameClientUseCase->execute($input);
    }
}
