<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\ClientManagement\ClientName;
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
        $client = new Client(id: $clientId, name: new ClientName('Acme Inc'));
        $this->assertSame('client_test-id', $client->id->value);
        $this->assertSame('Acme Inc', $client->name->value);
        $this->assertTrue($client->active);

        $renamedClient = $client->rename(new ClientName('New Name'));
        $this->assertSame('New Name', $renamedClient->name->value);
        $this->assertSame('client_test-id', $renamedClient->id->value);

        $deactivatedClient = $renamedClient->deactivate();
        $this->assertFalse($deactivatedClient->active);

        $reactivatedClient = $deactivatedClient->activate();
        $this->assertTrue($reactivatedClient->active);
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $clientId = new ClientId('client_test-id');
        new Client(id: $clientId, name: new ClientName('   '));
    }
}
