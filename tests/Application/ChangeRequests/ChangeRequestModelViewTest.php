<?php

declare(strict_types=1);

namespace App\Tests\Application\ChangeRequests;

use App\Application\ChangeRequests\ChangeRequestModelView;
use App\Application\Common\Interfaces\OutputInterface;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * @internal
 */
final class ChangeRequestModelViewTest extends TestCase
{
    public function testChangeRequestModelViewImplementsOutputInterface(): void
    {
        $modelView = new ChangeRequestModelView(
            id: 'cr_test-id',
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description',
            active: true
        );
        $this->assertInstanceOf(OutputInterface::class, $modelView);
    }

    public function testChangeRequestModelViewProperties(): void
    {
        $modelView = new ChangeRequestModelView(
            id: 'cr_test-id',
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description',
            active: true
        );
        $this->assertSame('cr_test-id', $modelView->id);
        $this->assertSame('project_test-id', $modelView->projectId);
        $this->assertSame('Test Change Request', $modelView->name);
        $this->assertSame('Test Description', $modelView->description);
        $this->assertTrue($modelView->active);
    }

    public function testChangeRequestModelViewIsReadonly(): void
    {
        $modelView = new ChangeRequestModelView(
            id: 'cr_test-id',
            projectId: 'project_test-id',
            name: 'Test Change Request',
            description: 'Test Description',
            active: true
        );
        $this->assertTrue(new ReflectionClass($modelView)->isReadOnly());
    }

    public function testChangeRequestModelViewIsFinal(): void
    {
        $this->assertTrue(new ReflectionClass(ChangeRequestModelView::class)->isFinal());
    }
}
