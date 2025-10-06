<?php

declare(strict_types=1);

namespace App\Application\Billing\Interfaces;

use App\Application\Billing\CreateRateModelView;
use App\Domain\Billing\Rate;

/**
 * Презентер для создания ставки.
 * Преобразует доменную сущность Rate в модель представления CreateRateModelView.
 */
interface CreateRatePresenterInterface
{
    /**
     * Преобразует доменную сущность Rate в модель представления.
     *
     * @param Rate $rate Доменная сущность ставки
     *
     * @return CreateRateModelView Модель представления для отображения
     */
    public function present(Rate $rate): CreateRateModelView;
}
