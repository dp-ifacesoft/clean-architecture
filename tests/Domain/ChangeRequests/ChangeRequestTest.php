<?php

declare(strict_types=1);

namespace App\Tests\Domain\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ChangeRequestTest extends TestCase
{
    public function testCreateAndActivation(): void
    {
        $cr = ChangeRequest::create(
            id: 'cr_test-id',
            projectId: 'project_test-id',
            name: '  Title  ',
            description: '  Desc  '
        );
        $this->assertSame('cr_test-id', $cr->id->value);
        $this->assertSame('project_test-id', $cr->projectId->value);
        $this->assertSame('Title', $cr->name->value);
        $this->assertSame('Desc', $cr->description);
        $this->assertTrue($cr->active);

        $deactivatedCr = $cr->deactivate();
        $this->assertFalse($deactivatedCr->active);

        $reactivatedCr = $deactivatedCr->activate();
        $this->assertTrue($reactivatedCr->active);
    }

    public function testEmptyTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ChangeRequest::create(
            id: 'cr_test-id',
            projectId: 'project_test-id',
            name: '   ',
            description: 'D'
        );
    }
}
