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
        $cr = new ChangeRequestEntity('cr1', 'p1', '  Title  ', '  Desc  ');
        $this->assertSame('cr1', $cr->id());
        $this->assertSame('p1', $cr->projectId);
        $this->assertSame('Title', $cr->title);
        $this->assertSame('Desc', $cr->description);
        $this->assertTrue($cr->active);

        $cr->deactivate();
        $this->assertFalse($cr->active);

        $cr->activate();
        $this->assertTrue($cr->active);
    }

    public function testEmptyProjectIdThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ChangeRequestEntity('cr1', '   ', 'T', 'D');
    }

    public function testEmptyTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ChangeRequestEntity('cr1', 'p1', '   ', 'D');
    }
}
