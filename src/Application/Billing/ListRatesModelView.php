<?php

declare(strict_types=1);

namespace App\Application\Billing;

use App\Application\Common\Interfaces\OutputInterface;
use App\Domain\Billing\Rate;
use App\Domain\ChangeRequests\ChangeRequest;
use App\Domain\IdentityAccess\Role;

/**
 * DTO-ответ со списком ставок для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class ListRatesModelView implements OutputInterface
{
    /**
     * @param Rate[]          $rates          Список ставок
     * @param Role[]          $roles          Список ролей
     * @param ChangeRequest[] $changeRequests Список запросов на изменения
     */
    public function __construct(
        public array $rates,
        public array $roles,
        public array $changeRequests,
    ) {}
}
