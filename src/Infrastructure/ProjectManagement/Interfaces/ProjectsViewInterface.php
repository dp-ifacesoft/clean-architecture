<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement\Interfaces;

use App\Application\ProjectManagement\Interfaces\ProjectsViewInterface as PresentationProjectsViewInterface;

/**
 * Интерфейс для представления проектов в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению проектов.
 */
interface ProjectsViewInterface extends PresentationProjectsViewInterface {}
