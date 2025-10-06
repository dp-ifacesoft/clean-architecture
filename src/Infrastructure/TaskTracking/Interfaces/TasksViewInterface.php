<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking\Interfaces;

use App\Application\TaskTracking\Interfaces\TasksViewInterface as PresentationTasksViewInterface;

/**
 * Интерфейс для представления tasksview в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению tasksview.
 */
interface TasksViewInterface extends PresentationTasksViewInterface {}
