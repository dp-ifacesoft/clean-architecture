<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

final readonly class AssignTaskUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private TaskManagerInterface $taskManager,
    ) {}

    public function execute(InputInterface $input): void
    {
        if (!$input instanceof AssignTaskInput) {
            throw new InvalidArgumentException('Expected AssignTaskInput.');
        }

        $task = $this->taskRepository->getById(
            $input->taskId
        );

        if (null === $task) {
            throw new RuntimeException('Task not found');
        }

        $this->taskManager->save(
            task: $task->assignTo(
                $input->roleAssignmentId
            )
        );
    }
}
