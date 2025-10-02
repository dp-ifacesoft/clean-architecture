<?php

declare(strict_types=1);

namespace App\Application\ClientManagement\Interfaces;

use App\Application\ClientManagement\DeactivateClientRequest;

interface DeactivateClientUseCaseInterface
{
    /**
     * Деактивирует существующего клиента.
     * Как использовать: передать DTO с идентификатором клиента.
     */
    public function execute(DeactivateClientRequest $request): void;
}