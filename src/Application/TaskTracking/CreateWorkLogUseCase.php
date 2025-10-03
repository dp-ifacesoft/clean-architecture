<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Application\TaskTracking\Interfaces\WorkLogPresenterInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogFactoryInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use InvalidArgumentException;

/**
 * Use-case создания записи о работе.
 * Как использовать: вызвать execute() с CreateWorkLogInput и получить WorkLogModelView.
 */
final readonly class CreateWorkLogUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private WorkLogRepositoryInterface $workLogRepository,
        private WorkLogFactoryInterface $workLogFactory,
        private WorkLogManagerInterface $workLogManager,
        private WorkLogPresenterInterface $workLogPresenter,
    ) {}

    /**
     * Создает запись WorkLog через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными записи, вернется модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateWorkLogInput) {
            throw new InvalidArgumentException('Expected CreateWorkLogInput.');
        }

        return $this->workLogPresenter->present(
            workLog: $this->workLogManager->save(
                workLog: $this->workLogFactory->create(
                    id: $this->workLogRepository->nextId(),
                    taskId: $input->taskId,
                    performerId: $input->performerId,
                    date: $input->date,
                    minutesSpent: $input->minutesSpent,
                    description: $input->description,
                )
            )
        );
    }
}
