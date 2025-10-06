<?php

declare(strict_types=1);

namespace App\Presentation\TaskTracking\Interfaces;

use App\Presentation\Common\Interfaces\ViewInterface;

/**
 * Интерфейс представления для запросов на изменения в Presentation слое.
 * Как использовать: реализовать в View классе для отображения данных о запросах на изменения.
 */
interface ChangeRequestsViewInterface extends ViewInterface {}
