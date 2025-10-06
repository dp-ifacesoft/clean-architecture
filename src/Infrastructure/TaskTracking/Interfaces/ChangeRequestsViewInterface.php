<?php

declare(strict_types=1);

namespace App\Infrastructure\TaskTracking\Interfaces;

use App\Presentation\TaskTracking\Interfaces\ChangeRequestsViewInterface as PresentationChangeRequestsViewInterface;

/**
 * Интерфейс для представления changerequestsview в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению changerequestsview.
 */
interface ChangeRequestsViewInterface extends PresentationChangeRequestsViewInterface {}
