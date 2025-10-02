<?php

declare(strict_types=1);

namespace App\Application\ClientManagement\Interfaces;

use App\Application\ClientManagement\CreateClientInput;
use App\Application\ClientManagement\CreateClientModelView;

interface CreateClientUseCaseInterface
{
    /**
     * Создает нового клиента в системе.
     * Как использовать: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(CreateClientInput $request): CreateClientModelView;
}
