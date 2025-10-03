<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Use-case переименования задачи.
 * Как использовать: вызвать execute() с RenameTaskInput.
 */
final readonly class RenameTaskUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private TaskManagerInterface $taskManager,
    ) {}

    /**
     * Переименовывает задачу, если она существует, и сохраняет изменения.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof RenameTaskInput) {
            throw new InvalidArgumentException('Expected RenameTaskInput.');
        }

        $task = $this->taskRepository->getById($input->id);

        if (null === $task) {
            throw new RuntimeException('Task not found');
        }

        $this->taskManager->save(
            task: $task->rename($input->name)
        );
    }
}
