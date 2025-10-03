<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;
use App\Application\Common\Interfaces\OutputInterface;
use App\Application\Common\Interfaces\QueryUseCaseInterface;
use App\Application\TaskTracking\Interfaces\TaskPresenterInterface;
use App\Domain\TaskTracking\Interfaces\TaskFactoryInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use InvalidArgumentException;

/**
 * Use-case создания задачи.
 * Как использовать: вызвать execute() с CreateTaskInput и получить TaskModelView.
 */
final readonly class CreateTaskUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private TaskFactoryInterface $taskFactory,
        private TaskManagerInterface $taskManager,
        private TaskPresenterInterface $taskPresenter,
    ) {}

    /**
     * Создает задачу через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с данными задачи, вернется модель представления задачи.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateTaskInput) {
            throw new InvalidArgumentException('Expected CreateTaskInput.');
        }

        return $this->taskPresenter->present(
            task: $this->taskManager->save(
                task: $this->taskFactory->create(
                    id: $this->taskRepository->nextId(),
                    crId: $input->crId,
                    name: $input->name,
                    roleAssignmentId: $input->roleAssignmentId,
                )
            )
        );
    }
}
