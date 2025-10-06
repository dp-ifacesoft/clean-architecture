<?php

declare(strict_types=1);

namespace App\Application\Billing;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\Billing\Interfaces\RateRepositoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\IdentityAccess\Interfaces\RoleRepositoryInterface;

/**
 * Юзкейс для получения списка ставок.
 * Как использовать: выполнить для получения всех ставок в системе.
 */
final readonly class ListRatesUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private RateRepositoryInterface $rateRepository,
        private RoleRepositoryInterface $roleRepository,
        private ChangeRequestRepositoryInterface $changeRequestRepository,
    ) {}

    /**
     * Выполняет получение списка ставок.
     *
     * @param InputInterface $input Входные данные для получения ставок
     *
     * @return ListRatesModelView Модель представления со списком ставок, ролей и запросов на изменения
     */
    public function execute(InputInterface $input): ListRatesModelView
    {
        $rates = $this->rateRepository->findAll();
        $roles = $this->roleRepository->findAll();
        $changeRequests = $this->changeRequestRepository->findAll();

        return new ListRatesModelView(
            rates: $rates->toArray(),
            roles: $roles->toArray(),
            changeRequests: $changeRequests->toArray(),
        );
    }
}
