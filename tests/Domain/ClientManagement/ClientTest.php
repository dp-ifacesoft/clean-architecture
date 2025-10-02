<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\Client;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ClientTest extends TestCase
{
    public function testCreateRenameAndToggleActive(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Acme Inc');
        $this->assertSame('client_test-id', $client->id->value);
        $this->assertSame('Acme Inc', $client->name->value);
        $this->assertTrue($client->active);

        $renamedClient = $client->rename('New Name');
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
        Client::create(id: 'client_test-id', name: '   ');
    }
}
