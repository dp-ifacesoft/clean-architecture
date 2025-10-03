<?php

declare(strict_types=1);

namespace App\Tests\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\ProjectManagement\CreateProjectInput;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class CreateProjectInputTest extends TestCase
{
    public function testCreateProjectInputImplementsInputInterface(): void
    {
        $input = new CreateProjectInput(clientId: 'client_test-id', name: 'Test Project');
        $this->assertInstanceOf(InputInterface::class, $input);
    }

    public function testCreateProjectInputProperties(): void
    {
        $input = new CreateProjectInput(clientId: 'client_test-id', name: 'Test Project');
        $this->assertSame('client_test-id', $input->clientId);
        $this->assertSame('Test Project', $input->name);
    }

    public function testCreateProjectInputIsReadonly(): void
    {
        $input = new CreateProjectInput(clientId: 'client_test-id', name: 'Test Project');
        $this->assertTrue(new ReflectionClass($input)->isReadOnly());
    }

    public function testCreateProjectInputIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(CreateProjectInput::class)->isFinal());
    }
}
