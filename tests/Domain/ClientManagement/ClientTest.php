<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\Entities\Client;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ClientTest extends TestCase
{
    public function testCreateRenameAndToggleActive(): void
    {
        $client = new Client('c1', 'Acme Inc');
        $this->assertSame('c1', $client->id());
        $this->assertSame('Acme Inc', $client->name);
        $this->assertTrue($client->active);

        $client->rename('New Name');
        $this->assertSame('New Name', $client->name);

        $client->deactivate();
        $this->assertFalse($client->active);

        $client->activate();
        $this->assertTrue($client->active);
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Client('c1', '   ');
    }
}
