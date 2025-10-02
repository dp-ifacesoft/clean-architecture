<?php

declare(strict_types=1);

namespace App\Tests\Domain\TaskTracking;

use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\WorkLog;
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
        $task = Task::create(
            id: 'task_test-id',
            crId: 'cr_test-id',
            name: '  Do something  '
        );
        $this->assertSame('task_test-id', $task->id->value);
        $this->assertSame('cr_test-id', $task->crId->value);
        $this->assertSame('Do something', $task->name->value);
        $this->assertNull($task->roleAssignmentId);

        $assignedTask = $task->assignTo('ra_test-id');
        $this->assertNotNull($assignedTask->roleAssignmentId);
        $this->assertSame('ra_test-id', $assignedTask->roleAssignmentId->value);

        $unassignedTask = $assignedTask->assignTo(null);
        $this->assertNull($unassignedTask->roleAssignmentId);
    }

    public function testEmptyTaskTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Task::create(
            id: 'task_test-id',
            crId: 'cr_test-id',
            name: '   '
        );
    }

    public function testWorkLogValidation(): void
    {
        $wl = WorkLog::create(
            id: 'wl_test-id',
            taskId: 'task_test-id',
            performerId: 'perf_test-id',
            date: new DateTimeImmutable('2024-06-02'),
            minutesSpent: 30,
            description: '  desc  '
        );
        $this->assertSame('wl_test-id', $wl->id->value);
        $this->assertSame('task_test-id', $wl->taskId->value);
        $this->assertSame('perf_test-id', $wl->performerId->value);
        $this->assertSame(30, $wl->minutesSpent);
        $this->assertSame('desc', $wl->description->value);

        $this->expectException(InvalidArgumentException::class);
        $wl->changeTime(0);
    }
}
