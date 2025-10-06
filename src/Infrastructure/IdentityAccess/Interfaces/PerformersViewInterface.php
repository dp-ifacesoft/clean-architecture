<?php

declare(strict_types=1);

namespace App\Infrastructure\IdentityAccess\Interfaces;

use App\Application\IdentityAccess\Interfaces\PerformersViewInterface as PresentationPerformersViewInterface;

/**
 * Интерфейс для представления performersview в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению performersview.
 */
interface PerformersViewInterface extends PresentationPerformersViewInterface {}
