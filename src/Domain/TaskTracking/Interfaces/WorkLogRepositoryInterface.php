<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Interfaces;

use App\Domain\Common\Interfaces\RepositoryInterface;
use App\Domain\TaskTracking\WorkLogEntity;

interface WorkLogRepositoryInterface extends RepositoryInterface
{
    public function getById(string $id): ?WorkLogEntity;

    public function save(WorkLogEntity $workLog): void;
}
