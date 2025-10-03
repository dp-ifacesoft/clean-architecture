<?php

declare(strict_types=1);

namespace App\Tests\Application\ClientManagement;

use App\Application\ClientManagement\CreateClientModelView;
use App\Application\Common\Interfaces\OutputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class CreateClientModelViewTest extends TestCase
{
    public function testCreateClientModelViewImplementsOutputInterface(): void
    {
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );
        $this->assertInstanceOf(OutputInterface::class, $modelView);
    }

    public function testCreateClientModelViewProperties(): void
    {
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );
        $this->assertSame('client_test-id', $modelView->id);
        $this->assertSame('Test Client', $modelView->name);
        $this->assertTrue($modelView->active);
    }

    public function testCreateClientModelViewIsReadonly(): void
    {
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );
        $this->assertTrue(new ReflectionClass($modelView)->isReadOnly());
    }

    public function testCreateClientModelViewIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(CreateClientModelView::class)->isFinal());
    }
}
