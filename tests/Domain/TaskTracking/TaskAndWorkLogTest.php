<?php

declare(strict_types=1);

namespace App\Tests\Domain\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\IdentityAccess\PerformerId;
use App\Domain\IdentityAccess\RoleAssignmentId;
use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\TaskTitle;
use App\Domain\TaskTracking\WorkLog;
use App\Domain\TaskTracking\WorkLogDescription;
use App\Domain\TaskTracking\WorkLogId;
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
        $taskId = new TaskId('task_test-id');
        $crId = new ChangeRequestId('cr_test-id');
        $task = new Task(
            id: $taskId,
            crId: $crId,
            title: new TaskTitle('  Do something  ')
        );
        $this->assertSame('task_test-id', $task->id->value);
        $this->assertSame('cr_test-id', $task->crId->value);
        $this->assertSame('Do something', $task->title->value);
        $this->assertNull($task->roleAssignmentId);

        $roleAssignmentId = new RoleAssignmentId('ra_test-id');
        $assignedTask = $task->assignTo($roleAssignmentId);
        $this->assertNotNull($assignedTask->roleAssignmentId);
        $this->assertSame('ra_test-id', $assignedTask->roleAssignmentId->value);

        $unassignedTask = $assignedTask->assignTo(null);
        $this->assertNull($unassignedTask->roleAssignmentId);
    }

    public function testEmptyTaskTitleThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $taskId = new TaskId('task_test-id');
        $crId = new ChangeRequestId('cr_test-id');
        new Task(
            id: $taskId,
            crId: $crId,
            title: new TaskTitle('   ')
        );
    }

    public function testWorkLogValidation(): void
    {
        $workLogId = new WorkLogId('wl_test-id');
        $taskId = new TaskId('task_test-id');
        $performerId = new PerformerId('perf_test-id');
        $wl = new WorkLog(
            id: $workLogId,
            taskId: $taskId,
            performerId: $performerId,
            date: new DateTimeImmutable('2024-06-02'),
            minutesSpent: 30,
            description: new WorkLogDescription('  desc  ')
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
