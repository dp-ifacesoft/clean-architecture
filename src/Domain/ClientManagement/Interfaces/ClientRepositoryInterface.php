<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface ClientRepositoryInterface extends RepositoryInterface
{
    /**
     * Возвращает клиента по идентификатору.
     * Только операции чтения (query). Для сохранения используйте ClientManagerInterface.
     */
    public function getById(ClientId $id): ?Client;
}
