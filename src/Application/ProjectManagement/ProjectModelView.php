<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными проекта для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ProjectModelView implements OutputInterface
{
    public function __construct(
        public string $id,
        public string $clientId,
        public string $name,
        public bool $active,
    ) {}
}
