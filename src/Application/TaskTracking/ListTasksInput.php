<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-входных данных для получения списка задач.
 * Как использовать: передается в use-case для получения списка задач.
 */
final readonly class ListTasksInput implements InputInterface
{
    public function __construct() {}
}
