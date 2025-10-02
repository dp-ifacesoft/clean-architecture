<?php

declare(strict_types=1);

namespace App\Application\ClientManagement\Interfaces;

use App\Application\ClientManagement\RenameClientInput;

interface RenameClientUseCaseInterface
{
    /**
     * Переименовывает существующего клиента.
     * Как использовать: передать DTO с идентификатором клиента и новым именем.
     */
    public function execute(RenameClientInput $request): void;
}
