<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\DeactivateClientInput;
use App\Application\Common\Interfaces\InputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class DeactivateClientInputTest extends TestCase
{
    public function testDeactivateClientInputImplementsInputInterface(): void
    {
        $input = new DeactivateClientInput(clientId: 'client_test-id');
        $this->assertInstanceOf(InputInterface::class, $input);
    }

    public function testDeactivateClientInputProperties(): void
    {
        $input = new DeactivateClientInput(clientId: 'client_test-id');
        $this->assertSame('client_test-id', $input->clientId);
    }

    public function testDeactivateClientInputIsReadonly(): void
    {
        $input = new DeactivateClientInput(clientId: 'client_test-id');
        $this->assertTrue(new ReflectionClass($input)->isReadOnly());
    }

    public function testDeactivateClientInputIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(DeactivateClientInput::class)->isFinal());
    }
}
