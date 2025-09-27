<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\TaskTracking\Interfaces\TaskManagerInterface;
use App\Domain\TaskTracking\Interfaces\TaskRepositoryInterface;
use InvalidArgumentException;

final class Task extends AggregateRoot
{
    public readonly string $crId;
    private string $title;
    private ?string $roleAssignmentId;
    private ?TaskRepositoryInterface $taskRepository = null;
    private ?TaskManagerInterface $taskManager = null;

    private function __construct(string $id, string $crId, string $title, ?string $roleAssignmentId = null)
    {
        parent::__construct($id);
        $this->crId = self::assertCrId($crId);
        $this->validateAndSetTitle($title);
        $this->assignTo($roleAssignmentId);
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ('' === $crId) {
            throw new InvalidArgumentException('CR ID is required');
        }

        return $crId;
    }

    private function validateAndSetTitle(string $title): void
    {
        $title = trim($title);
        if ('' === $title) {
            throw new InvalidArgumentException('Task title cannot be empty');
        }
        $this->title = $title;
    }

    public function assignTo(?string $roleAssignmentId): void
    {
        if (null !== $roleAssignmentId) {
            $roleAssignmentId = trim($roleAssignmentId);
            if ('' === $roleAssignmentId) {
                $roleAssignmentId = null;
            }
        }
        $this->roleAssignmentId = $roleAssignmentId;
    }

    /**
     * Создает новый экземпляр задачи с внедрением зависимостей.
     * Используется для создания задачи с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                   $crId,
        string                   $title,
        ?string                  $roleAssignmentId = null,
        ?TaskRepositoryInterface $taskRepository = null,
        ?TaskManagerInterface    $taskManager = null,
    ): self
    {
        $task = new self(id: uniqid('task_', true), crId: $crId, title: $title, roleAssignmentId: $roleAssignmentId);
        $task->setTaskRepository($taskRepository);
        $task->setTaskManager($taskManager);

        return $task;
    }

    // Accessors required by tests (compatibility layer)

    private function setTaskRepository(?TaskRepositoryInterface $taskRepository): void
    {
        $this->taskRepository = $taskRepository;
    }

    private function setTaskManager(?TaskManagerInterface $taskManager): void
    {
        $this->taskManager = $taskManager;
    }

    public function rename(string $title): void
    {
        $this->validateAndSetTitle($title);
    }

    public function save(TaskManagerInterface $manager): void
    {
        $manager->save($this);
    }

    public function title(): string
    {
        return $this->title;
    }

    public function roleAssignmentId(): ?string
    {
        return $this->roleAssignmentId;
    }
}
