<?php

declare(strict_types=1);

namespace App\Tests\Domain\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestEntity;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ChangeRequestTest extends TestCase
{
    public function testCreateAndActivation(): void
    {
        $cr = ChangeRequestEntity::create(projectId: 'p1', title: '  Title  ', description: '  Desc  ');
        $this->assertNotEmpty($cr->id());
        $this->assertSame('p1', $cr->projectId);
        $this->assertSame('Title', $cr->getTitle());
        $this->assertSame('Desc', $cr->getDescription());
        $this->assertTrue($cr->isActive());

        $cr->deactivate();
        $this->assertFalse($cr->isActive());

        $cr->activate();
        $this->assertTrue($cr->isActive());
    }

    public function testEmptyProjectIdThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ChangeRequestEntity::create(projectId: '   ', title: 'T', description: 'D');
    }

    public function testEmptyTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ChangeRequestEntity::create(projectId: 'p1', title: '   ', description: 'D');
    }
}
