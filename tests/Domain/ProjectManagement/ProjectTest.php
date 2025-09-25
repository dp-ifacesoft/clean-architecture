<?php

declare(strict_types=1);

namespace App\Tests\Domain\ProjectManagement;

use App\Domain\ProjectManagement\ProjectEntity;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ProjectTest extends TestCase
{
    public function testCreateProject(): void
    {
        $project = ProjectEntity::create(clientId: 'c1', name: '  Site  ');
        $this->assertNotEmpty($project->id());
        $this->assertSame('c1', $project->clientId);
        $this->assertSame('Site', $project->getName());
        $this->assertTrue($project->isActive());
    }

    public function testEmptyClientIdThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ProjectEntity::create(clientId: '   ', name: 'Site');
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ProjectEntity::create(clientId: 'c1', name: '   ');
    }
}
