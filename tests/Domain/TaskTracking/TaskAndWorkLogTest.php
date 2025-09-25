<?php

declare(strict_types=1);

namespace App\Tests\Domain\TaskTracking;

use App\Domain\TaskTracking\TaskEntity;
use App\Domain\TaskTracking\WorkLogEntity;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
final class TaskAndWorkLogTest extends TestCase
{
    public function testCreateTaskAndAssign(): void
    {
        $task = TaskEntity::create(crId: 'cr1', title: '  Do something  ');
        $this->assertNotEmpty($task->id());
        $this->assertSame('cr1', $task->crId);
        $this->assertSame('Do something', $task->title());
        $this->assertNull($task->roleAssignmentId());

        $task->assignTo('  ra1  ');
        $this->assertSame('ra1', $task->roleAssignmentId());

        $task->assignTo('   '); // becomes null
        $this->assertNull($task->roleAssignmentId());
    }

    public function testEmptyTaskTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        TaskEntity::create(crId: 'cr1', title: '   ');
    }

    public function testWorkLogValidation(): void
    {
        $wl = WorkLogEntity::create(
            taskId: 't1',
            performerId: 'perf1',
            date: new DateTimeImmutable('2024-06-02'),
            minutesSpent: 30,
            description: '  desc  '
        );
        $this->assertNotEmpty($wl->id());
        $this->assertSame('t1', $wl->taskId());
        $this->assertSame('perf1', $wl->performerId());
        $this->assertSame(30, $wl->minutesSpent());
        $this->assertSame('desc', $wl->description());

        $this->expectException(InvalidArgumentException::class);
        WorkLogEntity::create(
            taskId: 't1',
            performerId: 'perf1',
            date: new DateTimeImmutable('2024-06-02'),
            minutesSpent: 0,
            description: 'd'
        );
    }
}
