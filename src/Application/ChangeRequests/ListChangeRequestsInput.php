<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-входные данные для получения списка запросов на изменения.
 * Как использовать: передавать в ListChangeRequestsUseCase для получения CR.
 */
final readonly class ListChangeRequestsInput implements InputInterface {}
