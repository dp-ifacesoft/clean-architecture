<?php

declare(strict_types=1);

namespace App\Tests\Domain\ProjectManagement;

use App\Domain\ClientManagement\ClientId;
use App\Domain\ProjectManagement\Project;
use App\Domain\ProjectManagement\ProjectId;
use App\Domain\ProjectManagement\ProjectName;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ProjectTest extends TestCase
{
    public function testCreateProject(): void
    {
        $projectId = new ProjectId('project_test-id');
        $clientId = new ClientId('client_test-id');
        $project = new Project(
            id: $projectId,
            clientId: $clientId,
            name: new ProjectName('  Site  ')
        );
        $this->assertSame('project_test-id', $project->id->value);
        $this->assertSame('client_test-id', $project->clientId->value);
        $this->assertSame('Site', $project->name->value);
        $this->assertTrue($project->active);
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $projectId = new ProjectId('project_test-id');
        $clientId = new ClientId('client_test-id');
        new Project(
            id: $projectId,
            clientId: $clientId,
            name: new ProjectName('   ')
        );
    }
}
