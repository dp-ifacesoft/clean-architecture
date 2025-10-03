<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\CreateClientInput;
use App\Application\Common\Interfaces\InputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class CreateClientInputTest extends TestCase
{
    public function testCreateClientInputImplementsInputInterface(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $this->assertInstanceOf(InputInterface::class, $input);
    }

    public function testCreateClientInputProperties(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $this->assertSame('Test Client', $input->name);
    }

    public function testCreateClientInputIsReadonly(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $this->assertTrue(new ReflectionClass($input)->isReadOnly());
    }

    public function testCreateClientInputIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(CreateClientInput::class)->isFinal());
    }
}
