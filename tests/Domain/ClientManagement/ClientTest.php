<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ClientTest extends TestCase
{
    public function testCreateRenameAndToggleActive(): void
    {
        $clientId = new ClientId('client_test-id');
        $client = new Client(id: $clientId, name: 'Acme Inc');
        $this->assertSame('client_test-id', $client->id->value);
        $this->assertSame('Acme Inc', $client->getName());
        $this->assertTrue($client->isActive());

        $client->rename('New Name');
        $this->assertSame('New Name', $client->getName());

        $client->deactivate();
        $this->assertFalse($client->isActive());

        $client->activate();
        $this->assertTrue($client->isActive());
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $clientId = new ClientId('client_test-id');
        new Client(id: $clientId, name: '   ');
    }
}
