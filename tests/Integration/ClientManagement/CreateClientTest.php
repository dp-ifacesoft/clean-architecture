<?php

declare(strict_types=1);

namespace App\Tests\Integration\ClientManagement;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * @internal
 */
final class CreateClientTest extends WebTestCase
{
    public function testCreateClientSuccess(): void
    {
        $client = self::createClient();

        $client->request(
            method: 'POST',
            uri: '/clients/create',
            parameters: [
                'name' => 'Test Client',
            ]
        );

        $response = $client->getResponse();

        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());
        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertStringContainsString('Test Client', $content);
    }

    public function testCreateClientWithEmptyName(): void
    {
        $client = self::createClient();

        $client->request(
            method: 'POST',
            uri: '/clients/create',
            parameters: [
                'name' => '',
            ]
        );

        $response = $client->getResponse();

        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());
        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertStringContainsString('Client name cannot be empty', $content);
    }

    public function testCreateClientWithWhitespaceOnly(): void
    {
        $client = self::createClient();

        $client->request(
            method: 'POST',
            uri: '/clients/create',
            parameters: [
                'name' => '   ',
            ]
        );

        $response = $client->getResponse();

        $this->assertSame(Response::HTTP_OK, $response->getStatusCode());
        $content = $response->getContent();
        $this->assertNotFalse($content);
        $this->assertStringContainsString('Client name cannot be empty', $content);
    }
}
