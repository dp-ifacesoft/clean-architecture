<?php

declare(strict_types=1);

namespace App\Application\Billing;

use App\Application\Billing\Interfaces\CreateRatePresenterInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Domain\Billing\Interfaces\RateFactoryInterface;
use App\Domain\Billing\Interfaces\RateManagerInterface;
use App\Domain\Common\ValueObject\DateRange;
use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Use-case создания ставки.
 * Как использовать: вызвать execute() с CreateRateInput и получить CreateRateModelView.
 */
final readonly class CreateRateUseCase implements QueryUseCaseInterface
{
    /**
     * Ca     * Фабрика, менеджер и презентер ставки.
     */
    public function __construct(
        private RateFactoryInterface $rateFactory,
        private RateManagerInterface $rateManager,
        private CreateRatePresenterInterface $createRatePresenter,
    ) {}

    /**
     * Создает ставку через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с параметрами ставки, вернется модель представления.
     */
    public function execute(InputInterface $input): CreateRateModelView
    {
        if (!$input instanceof CreateRateInput) {
            throw new InvalidArgumentException('Expected CreateRateInput.');
        }

        $rate = $this->rateFactory->create(
            roleId: $input->roleId,
            crId: $input->changeRequestId,
            amountCentsPerHour: (int) ($input->amount * 100),
            currency: $input->currency,
            period: new DateRange(
                new DateTimeImmutable(),
                new DateTimeImmutable('+1 year')
            )
        );
        $this->rateManager->save(rate: $rate);

        return $this->createRatePresenter->present(rate: $rate);
    }
}
