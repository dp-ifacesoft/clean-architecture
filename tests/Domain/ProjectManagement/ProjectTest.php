<?php

declare(strict_types=1);

namespace App\Tests\Domain\ProjectManagement;

use App\Domain\ProjectManagement\Project;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ProjectTest extends TestCase
{
    public function testCreateProject(): void
    {
        $project = Project::create(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: '  Site  '
        );
        $this->assertSame('project_test-id', $project->id->value);
        $this->assertSame('client_test-id', $project->clientId->value);
        $this->assertSame('Site', $project->name->value);
        $this->assertTrue($project->active);
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Project::create(
            id: 'project_test-id',
            clientId: 'client_test-id',
            name: '   '
        );
    }
}
