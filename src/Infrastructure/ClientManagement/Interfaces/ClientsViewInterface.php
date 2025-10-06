<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement\Interfaces;

use App\Application\ClientManagement\Interfaces\ClientsViewInterface as PresentationClientsViewInterface;

/**
 * Интерфейс для представления клиентов в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению клиентов.
 */
interface ClientsViewInterface extends PresentationClientsViewInterface {}
