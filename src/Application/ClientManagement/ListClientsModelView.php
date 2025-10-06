<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\OutputInterface;
use App\Domain\ClientManagement\Client;

/**
 * DTO-ответ со списком клиентов для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListClientsModelView implements OutputInterface
{
    /**
     * @param Client[] $clients Список клиентов
     */
    public function __construct(
        public array $clients,
    ) {}
}
