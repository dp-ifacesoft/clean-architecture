<?php

declare(strict_types=1);

namespace App\Application\Billing;

use App\Application\Common\Interfaces\OutputInterface;

/**
 * DTO-ответ с данными ставки для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class CreateRateModelView implements OutputInterface
{
    /**
     * Идентификатор ставки в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Идентификатор роли. */
        public string $roleId,
        /** Идентификатор запроса на изменения. */
        public string $changeRequestId,
        /** Сумма ставки. */
        public float $amount,
        /** Валюта ставки. */
        public string $currency,
    ) {}
}
