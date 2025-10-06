<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-входных данных для получения списка записей о работе.
 * Как использовать: передается в use-case для получения списка записей о работе.
 */
final readonly class ListWorkLogsInput implements InputInterface
{
    public function __construct() {}
}
