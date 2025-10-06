<?php

declare(strict_types=1);

namespace App\Application\IdentityAccess;

use App\Application\Common\Interfaces\OutputInterface;
use App\Domain\IdentityAccess\Performer;

/**
 * DTO-ответ со списком исполнителей для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListPerformersModelView implements OutputInterface
{
    /**
     * @param Performer[] $performers Список исполнителей
     */
    public function __construct(
        public array $performers,
    ) {}
}
