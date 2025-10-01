<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\Common\Abstracts\AggregateRoot;

final readonly class RoleAssignment extends AggregateRoot
{
    public ChangeRequestId $crId; // ChangeRequest ID
    public PerformerId $performerId;
    public RoleId $roleId;
    public bool $active;

    public function __construct(RoleAssignmentId $id, ChangeRequestId $crId, PerformerId $performerId, RoleId $roleId, bool $active = true)
    {
        parent::__construct($id);
        $this->crId = $crId;
        $this->performerId = $performerId;
        $this->roleId = $roleId;
        $this->active = $active;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }
}
