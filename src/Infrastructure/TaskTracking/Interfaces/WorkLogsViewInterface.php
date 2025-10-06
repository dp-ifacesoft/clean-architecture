<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking\Interfaces;

use App\Application\TaskTracking\Interfaces\WorkLogsViewInterface as PresentationWorkLogsViewInterface;

/**
 * Интерфейс для представления worklogsview в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению worklogsview.
 */
interface WorkLogsViewInterface extends PresentationWorkLogsViewInterface {}
