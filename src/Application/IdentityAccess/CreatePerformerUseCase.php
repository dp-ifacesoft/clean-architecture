<?php

declare(strict_types=1);

namespace App\Application\IdentityAccess;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Application\IdentityAccess\Interfaces\CreatePerformerPresenterInterface;
use App\Domain\IdentityAccess\Interfaces\PerformerFactoryInterface;
use App\Domain\IdentityAccess\Interfaces\PerformerManagerInterface;
use InvalidArgumentException;

/**
 * Use-case создания исполнителя.
 * Как использовать: вызвать execute() с CreatePerformerInput и получить CreatePerformerModelView.
 */
final readonly class CreatePerformerUseCase implements QueryUseCaseInterface
{
    /**
     * Фабрика, менеджер и презентер исполнителя.
     */
    public function __construct(
        private PerformerFactoryInterface $performerFactory,
        private PerformerManagerInterface $performerManager,
        private CreatePerformerPresenterInterface $createPerformerPresenter,
    ) {}

    /**
     * Создает исполнителя через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем исполнителя, вернется модель представления.
     */
    public function execute(InputInterface $input): CreatePerformerModelView
    {
        if (!$input instanceof CreatePerformerInput) {
            throw new InvalidArgumentException('Expected CreatePerformerInput.');
        }

        $performer = $this->performerFactory->create(name: $input->name);
        $this->performerManager->save(performer: $performer);

        return $this->createPerformerPresenter->present(performer: $performer);
    }
}
