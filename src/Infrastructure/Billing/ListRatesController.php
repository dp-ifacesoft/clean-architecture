<?php

declare(strict_types=1);

namespace App\Infrastructure\Billing;

use App\Application\Billing\ListRatesModelView;
use App\Application\Billing\ListRatesUseCase;
use App\Application\Common\Interfaces\InputInterface;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Контроллер для отображения списка ставок.
 * Показывает все ставки и формы для работы с ними.
 */
#[Route('/rates', name: 'rates_list', methods: ['GET'])]
final readonly class ListRatesController
{
    public function __construct(
        private ListRatesUseCase $listRatesUseCase,
    ) {}

    /**
     * Отображает список всех ставок.
     * Как использовать: GET запрос на /rates.
     */
    public function __invoke(): ListRatesModelView
    {
        return $this->listRatesUseCase->execute(new class implements InputInterface {});
    }
}
