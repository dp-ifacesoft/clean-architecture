<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\FactoryInterface;
use App\Domain\TaskTracking\Task;

interface TaskFactoryInterface extends FactoryInterface
{
    public function create(string $crId, string $title, ?string $roleAssignmentId = null): Task;
}
