<?php

declare(strict_types=1);

namespace App\Application\Billing;

use App\Application\Common\Interfaces\InputInterface;

/**
 * Входные данные для создания ставки.
 * Как использовать: передать в CreateRateUseCase для создания новой ставки.
 */
final readonly class CreateRateInput implements InputInterface
{
    public function __construct(
        public string $roleId,
        public string $changeRequestId,
        public float $amount,
        public string $currency
    ) {}
}
