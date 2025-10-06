<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\OutputInterface;
use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\ProjectManagement\Project;

/**
 * DTO-ответ со списком запросов на изменения для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListChangeRequestsModelView implements OutputInterface
{
    /**
     * @param ChangeRequest[] $changeRequests Список запросов на изменения
     * @param Project[]       $projects       Список проектов
     */
    public function __construct(
        public array $changeRequests,
        public array $projects,
    ) {}
}
