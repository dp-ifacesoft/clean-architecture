<?php

declare(strict_types=1);

namespace App\Tests\Application\ProjectManagement;

use App\Application\Common\Interfaces\OutputInterface;
use App\Application\ProjectManagement\ProjectModelView;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class ProjectModelViewTest extends TestCase
{
    public function testProjectModelViewImplementsOutputInterface(): void
    {
        $modelView = new ProjectModelView(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: 'Test Project',
            active: true
        );
        $this->assertInstanceOf(OutputInterface::class, $modelView);
    }

    public function testProjectModelViewProperties(): void
    {
        $modelView = new ProjectModelView(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: 'Test Project',
            active: true
        );
        $this->assertSame('project_test-id', $modelView->id);
        $this->assertSame('client_test-id', $modelView->clientId);
        $this->assertSame('Test Project', $modelView->name);
        $this->assertTrue($modelView->active);
    }

    public function testProjectModelViewIsReadonly(): void
    {
        $modelView = new ProjectModelView(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: 'Test Project',
            active: true
        );
        $this->assertTrue(new ReflectionClass($modelView)->isReadOnly());
    }

    public function testProjectModelViewIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(ProjectModelView::class)->isFinal());
    }
}
