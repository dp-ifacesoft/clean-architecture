<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\DeactivateClientInput;
use App\Application\ClientManagement\DeactivateClientUseCase;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use InvalidArgumentException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * @internal
 */
final class DeactivateClientUseCaseTest extends TestCase
{
    private DeactivateClientUseCase $useCase;

    /** @var ClientRepositoryInterface&MockObject */
    private ClientRepositoryInterface $clientRepository;

    /** @var ClientManagerInterface&MockObject */
    private ClientManagerInterface $clientManager;

    protected function setUp(): void
    {
        $this->clientRepository = $this->createMock(ClientRepositoryInterface::class);
        $this->clientManager = $this->createMock(ClientManagerInterface::class);

        $this->useCase = new DeactivateClientUseCase(
            $this->clientRepository,
            $this->clientManager
        );
    }

    public function testExecuteDeactivatesClientSuccessfully(): void
    {
        $input = new DeactivateClientInput(clientId: 'client_test-id');
        $clientId = new ClientId('client_test-id');
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $deactivatedClient = $client->deactivate();

        $this->clientRepository
            ->expects($this->once())
            ->method('getById')
            ->with($clientId)
            ->willReturn($client)
        ;

        $this->clientManager
            ->expects($this->once())
            ->method('save')
            ->with($deactivatedClient)
            ->willReturn($deactivatedClient)
        ;

        $this->useCase->execute($input);
    }

    public function testExecuteThrowsExceptionForInvalidInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected DeactivateClientInput.');

        $invalidInput = new class implements InputInterface {};

        $this->useCase->execute($invalidInput);
    }

    public function testExecuteThrowsExceptionWhenClientNotFound(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Client not found');

        $input = new DeactivateClientInput(clientId: 'client_nonexistent-id');
        $clientId = new ClientId('client_nonexistent-id');

        $this->clientRepository
            ->expects($this->once())
            ->method('getById')
            ->with($clientId)
            ->willReturn(null)
        ;

        $this->clientManager
            ->expects($this->never())
            ->method('save')
        ;

        $this->useCase->execute($input);
    }
}
