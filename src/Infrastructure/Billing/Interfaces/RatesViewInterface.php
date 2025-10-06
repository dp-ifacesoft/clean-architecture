<?php

declare(strict_types=1);

namespace App\Infrastructure\Billing\Interfaces;

use App\Application\Billing\Interfaces\RatesViewInterface as PresentationRatesViewInterface;

/**
 * Интерфейс для представления ratesview в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению ratesview.
 */
interface RatesViewInterface extends PresentationRatesViewInterface {}
