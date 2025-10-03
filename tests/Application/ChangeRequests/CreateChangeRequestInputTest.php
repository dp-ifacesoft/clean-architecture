<?php

declare(strict_types=1);

namespace App\Tests\Application\ChangeRequests;

use App\Application\ChangeRequests\CreateChangeRequestInput;
use App\Application\Common\Interfaces\InputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class CreateChangeRequestInputTest extends TestCase
{
    public function testCreateChangeRequestInputImplementsInputInterface(): void
    {
        $input = new CreateChangeRequestInput(
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description'
        );
        $this->assertInstanceOf(InputInterface::class, $input);
    }

    public function testCreateChangeRequestInputProperties(): void
    {
        $input = new CreateChangeRequestInput(
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description'
        );
        $this->assertSame('project_test-id', $input->projectId);
        $this->assertSame('Test Change Request', $input->name);
        $this->assertSame('Test Description', $input->description);
    }

    public function testCreateChangeRequestInputIsReadonly(): void
    {
        $input = new CreateChangeRequestInput(
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description'
        );
        $this->assertTrue(new ReflectionClass($input)->isReadOnly());
    }

    public function testCreateChangeRequestInputIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(CreateChangeRequestInput::class)->isFinal());
    }
}
