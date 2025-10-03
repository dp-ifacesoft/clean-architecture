<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\CreateClientInput;
use App\Application\ClientManagement\CreateClientModelView;
use App\Application\ClientManagement\CreateClientUseCase;
use App\Application\ClientManagement\Interfaces\CreateClientPresenterInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\ClientManagement\Interfaces\ClientRepositoryInterface;
use InvalidArgumentException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class CreateClientUseCaseTest extends TestCase
{
    private CreateClientUseCase $useCase;

    /** @var ClientRepositoryInterface&MockObject */
    private ClientRepositoryInterface $clientRepository;

    /** @var ClientFactoryInterface&MockObject */
    private ClientFactoryInterface $clientFactory;

    /** @var ClientManagerInterface&MockObject */
    private ClientManagerInterface $clientManager;

    /** @var CreateClientPresenterInterface&MockObject */
    private CreateClientPresenterInterface $presenter;

    protected function setUp(): void
    {
        $this->clientRepository = $this->createMock(ClientRepositoryInterface::class);
        $this->clientFactory = $this->createMock(ClientFactoryInterface::class);
        $this->clientManager = $this->createMock(ClientManagerInterface::class);
        $this->presenter = $this->createMock(CreateClientPresenterInterface::class);

        $this->useCase = new CreateClientUseCase(
            $this->clientRepository,
            $this->clientFactory,
            $this->clientManager,
            $this->presenter
        );
    }

    public function testExecuteCreatesClientSuccessfully(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $clientIdString = 'client_test-id';
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );

        $this->clientRepository
            ->expects($this->once())
            ->method('nextId')
            ->willReturn($clientIdString)
        ;

        $this->clientFactory
            ->expects($this->once())
            ->method('create')
            ->with('client_test-id', 'Test Client')
            ->willReturn($client)
        ;

        $this->clientManager
            ->expects($this->once())
            ->method('save')
            ->with($client)
            ->willReturn($client)
        ;

        $this->presenter
            ->expects($this->once())
            ->method('present')
            ->with($client)
            ->willReturn($modelView)
        ;

        $result = $this->useCase->execute($input);

        $this->assertSame($modelView, $result);
        $this->assertInstanceOf(CreateClientModelView::class, $result);
    }

    public function testExecuteThrowsExceptionForInvalidInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected CreateClientInput.');

        $invalidInput = new class implements InputInterface {};

        $this->useCase->execute($invalidInput);
    }

    public function testExecuteUsesRepositoryForNextId(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $clientIdString = 'client_generated-id';
        $client = Client::create(id: 'client_generated-id', name: 'Test Client');
        $modelView = new CreateClientModelView(
            id: 'client_generated-id',
            name: 'Test Client',
            active: true
        );

        $this->clientRepository
            ->expects($this->once())
            ->method('nextId')
            ->willReturn($clientIdString)
        ;

        $this->clientFactory
            ->expects($this->once())
            ->method('create')
            ->with('client_generated-id', 'Test Client')
            ->willReturn($client)
        ;

        $this->clientManager
            ->expects($this->once())
            ->method('save')
            ->with($client)
            ->willReturn($client)
        ;

        $this->presenter
            ->expects($this->once())
            ->method('present')
            ->with($client)
            ->willReturn($modelView)
        ;

        /** @var CreateClientModelView $result */
        $result = $this->useCase->execute($input);

        $this->assertSame('client_generated-id', $result->id);
    }
}
