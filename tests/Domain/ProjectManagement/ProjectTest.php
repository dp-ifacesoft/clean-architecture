<?php

declare(strict_types=1);

namespace App\Tests\Domain\ProjectManagement;

use App\Domain\ProjectManagement\Entities\Project;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ProjectTest extends TestCase
{
    public function testCreateProject(): void
    {
        $project = new Project('p1', 'c1', '  Site  ');
        $this->assertSame('p1', $project->id());
        $this->assertSame('c1', $project->clientId);
        $this->assertSame('Site', $project->name);
        $this->assertTrue($project->active);
    }

    public function testEmptyClientIdThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Project('p1', '   ', 'Site');
    }

    public function testEmptyNameThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Project('p1', 'c1', '   ');
    }
}
