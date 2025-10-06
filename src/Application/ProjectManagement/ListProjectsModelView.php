<?php

declare(strict_types=1);

namespace App\Application\ProjectManagement;

use App\Application\Common\Interfaces\OutputInterface;
use App\Domain\ClientManagement\Client;
use App\Domain\ProjectManagement\Project;

/**
 * DTO-ответ со списком проектов для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListProjectsModelView implements OutputInterface
{
    /**
     * @param Project[] $projects Список проектов
     * @param Client[]  $clients  Список клиентов
     */
    public function __construct(
        public array $projects,
        public array $clients,
    ) {}
}
