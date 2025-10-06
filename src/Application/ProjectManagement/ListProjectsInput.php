<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\InputInterface;

/**
 * Входной DTO для получения списка проектов.
 * Как использовать: передать в UseCase для получения списка проектов.
 */
final readonly class ListProjectsInput implements InputInterface
{
    // Входной DTO не содержит параметров, так как запрос списка проектов не требует входных данных
}
