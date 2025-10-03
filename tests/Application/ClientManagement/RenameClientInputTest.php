<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\RenameClientInput;
use App\Application\Common\Interfaces\InputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class RenameClientInputTest extends TestCase
{
    public function testRenameClientInputImplementsInputInterface(): void
    {
        $input = new RenameClientInput(clientId: 'client_test-id', name: 'New Name');
        $this->assertInstanceOf(InputInterface::class, $input);
    }

    public function testRenameClientInputProperties(): void
    {
        $input = new RenameClientInput(clientId: 'client_test-id', name: 'New Name');
        $this->assertSame('client_test-id', $input->clientId);
        $this->assertSame('New Name', $input->name);
    }

    public function testRenameClientInputIsReadonly(): void
    {
        $input = new RenameClientInput(clientId: 'client_test-id', name: 'New Name');
        $this->assertTrue(new ReflectionClass($input)->isReadOnly());
    }

    public function testRenameClientInputIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(RenameClientInput::class)->isFinal());
    }
}
