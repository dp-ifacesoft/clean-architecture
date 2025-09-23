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
        $task = new TaskEntity('t1', 'cr1', '  Do something  ');
        $this->assertSame('t1', $task->id());
        $this->assertSame('cr1', $task->crId());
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
        new TaskEntity('t1', 'cr1', '   ');
    }

    public function testWorkLogValidation(): void
    {
        $wl = new WorkLogEntity('wl1', 't1', 'perf1', new DateTimeImmutable('2024-06-02'), 30, '  desc  ');
        $this->assertSame('wl1', $wl->id());
        $this->assertSame('t1', $wl->taskId());
        $this->assertSame('perf1', $wl->performerId());
        $this->assertSame(30, $wl->minutesSpent());
        $this->assertSame('desc', $wl->description());

        $this->expectException(InvalidArgumentException::class);
        new WorkLogEntity('wl2', 't1', 'perf1', new DateTimeImmutable('2024-06-02'), 0, 'd');
    }
}
