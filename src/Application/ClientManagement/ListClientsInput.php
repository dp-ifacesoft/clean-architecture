<?php

declare(strict_types=1);

namespace App\Application\ClientManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-входные данные для получения списка клиентов.
 * Как использовать: передавать в ListClientsUseCase для получения клиентов.
 */
final readonly class ListClientsInput implements InputInterface {}
