<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\RoleAssignmentId;
use InvalidArgumentException;

final readonly class Task extends AggregateRoot
{
    public ChangeRequestId $crId;
    public string $title;
    public ?RoleAssignmentId $roleAssignmentId;

    public function __construct(TaskId $id, ChangeRequestId $crId, string $title, ?RoleAssignmentId $roleAssignmentId = null)
    {
        parent::__construct($id);
        $this->crId = $crId;
        $this->validateAndSetTitle($title);
        $this->assignTo($roleAssignmentId);
    }

    public function assignTo(?RoleAssignmentId $roleAssignmentId): void
    {
        $this->roleAssignmentId = $roleAssignmentId;
    }

    public function rename(string $title): void
    {
        $this->validateAndSetTitle($title);
    }

    private function validateAndSetTitle(string $title): void
    {
        $title = trim($title);
        if ('' === $title) {
            throw new InvalidArgumentException('Task title cannot be empty');
        }
        $this->title = $title;
    }
}
