<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Interfaces;

use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\ChangeRequestTitle;
use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\ProjectManagement\ProjectId;

interface ChangeRequestFactoryInterface extends FactoryInterface
{
    public function create(ChangeRequestId $id, ProjectId $projectId, ChangeRequestTitle $title, string $description): ChangeRequest;
}
