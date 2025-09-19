<?php

declare(strict_types=1);

namespace App\Tests\Domain\ClientManagement;

use App\Domain\ClientManagement\Entities\Client;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testCreateClient(): void
    {
        $client = new Client('c1', '  Acme  ');
        $this->assertSame('c1', $client->id());
        $this->assertSame('Acme', $client->name);
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Client('c1', '   ');
    }

    public function testRename(): void
    {
        $client = new Client('c1', 'Acme');
        $client->rename(' New Name ');
        $this->assertSame('New Name', $client->name);
    }
}
