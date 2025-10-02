<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\IdentityAccess\RoleAssignmentId;
use App\Domain\TaskTracking\Task;
use App\Domain\TaskTracking\TaskId;
use App\Domain\TaskTracking\TaskTitle;

interface TaskFactoryInterface extends FactoryInterface
{
    public function create(TaskId $id, ChangeRequestId $crId, TaskTitle $title, ?RoleAssignmentId $roleAssignmentId = null): Task;
}
