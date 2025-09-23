<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\ClientEntity;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ClientTest extends TestCase
{
    public function testCreateRenameAndToggleActive(): void
    {
        $client = new ClientEntity('c1', 'Acme Inc');
        $this->assertSame('c1', $client->id());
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
        new ClientEntity('c1', '   ');
    }
}
