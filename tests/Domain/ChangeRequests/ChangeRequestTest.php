<?php

declare(strict_types=1);

namespace App\Tests\Domain\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\ChangeRequestTitle;
use App\Domain\ProjectManagement\ProjectId;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class ChangeRequestTest extends TestCase
{
    public function testCreateAndActivation(): void
    {
        $crId = new ChangeRequestId('cr_test-id');
        $projectId = new ProjectId('project_test-id');
        $cr = new ChangeRequest(
            id: $crId,
            projectId: $projectId,
            title: new ChangeRequestTitle('  Title  '),
            description: '  Desc  '
        );
        $this->assertSame('cr_test-id', $cr->id->value);
        $this->assertSame('project_test-id', $cr->projectId->value);
        $this->assertSame('Title', $cr->title->value);
        $this->assertSame('  Desc  ', $cr->description);
        $this->assertTrue($cr->active);

        $deactivatedCr = $cr->deactivate();
        $this->assertFalse($deactivatedCr->active);

        $reactivatedCr = $deactivatedCr->activate();
        $this->assertTrue($reactivatedCr->active);
    }

    public function testEmptyTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $crId = new ChangeRequestId('cr_test-id');
        $projectId = new ProjectId('project_test-id');
        new ChangeRequest(
            id: $crId,
            projectId: $projectId,
            title: new ChangeRequestTitle('   '),
            description: 'D'
        );
    }
}
