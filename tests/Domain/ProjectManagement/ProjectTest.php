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
        $project = Project::create(clientId: 'c1', name: '  Site  ');
        $this->assertNotEmpty($project->id());
        $this->assertSame('c1', $project->clientId);
        $this->assertSame('Site', $project->getName());
        $this->assertTrue($project->isActive());
    }

    public function testEmptyClientIdThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Project::create(clientId: '   ', name: 'Site');
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Project::create(clientId: 'c1', name: '   ');
    }
}
