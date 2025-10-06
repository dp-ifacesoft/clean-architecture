<?php

declare(strict_types=1);

namespace App\Infrastructure\Billing;

use App\Application\Billing\CreateRateInput;
use App\Application\Billing\CreateRateModelView;
use App\Application\Billing\CreateRateUseCase;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для создания ставки.
 * Создает новую ставку через use-case и отображает результат.
 */
#[Route('/rates/create', name: 'rates_create', methods: ['POST'])]
final readonly class CreateRateController
{
    public function __construct(
        private CreateRateUseCase $createRateUseCase,
    ) {}

    /**
     * Создает новую ставку.
     * Как использовать: POST запрос с параметрами roleId, changeRequestId, amount и currency.
     */
    public function __invoke(CreateRateInput $input): CreateRateModelView
    {
        return $this->createRateUseCase->execute($input);
    }
}
