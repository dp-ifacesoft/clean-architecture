<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class ChangeRequest extends AggregateRoot
{
    public readonly string $projectId;
    private string $title;
    private string $description;
    private bool $active;
    private ?ChangeRequestRepositoryInterface $changeRequestRepository = null;
    private ?ChangeRequestManagerInterface $changeRequestManager = null;

    private function __construct(string $id, string $projectId, string $title, string $description, bool $active = true)
    {
        parent::__construct($id);
        $this->projectId = self::assertProjectId($projectId);
        $this->validateAndSetTitle($title);
        $this->rewriteDescription($description);
        $this->active = $active;
    }

    private static function assertProjectId(string $projectId): string
    {
        $projectId = trim($projectId);
        if ('' === $projectId) {
            throw new InvalidArgumentException('Project ID is required');
        }

        return $projectId;
    }

    private function validateAndSetTitle(string $title): void
    {
        $title = trim($title);
        if ('' === $title) {
            throw new InvalidArgumentException('Title cannot be empty');
        }
        $this->title = $title;
    }

    public function rewriteDescription(string $description): void
    {
        $this->description = trim($description);
    }

    /**
     * Создает новый экземпляр запроса на изменение с внедрением зависимостей.
     * Используется для создания CR с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                            $projectId,
        string                            $title,
        string                            $description,
        ?ChangeRequestRepositoryInterface $changeRequestRepository = null,
        ?ChangeRequestManagerInterface    $changeRequestManager = null,
    ): self
    {
        $changeRequest = new self(id: uniqid('cr_', true), projectId: $projectId, title: $title, description: $description);
        $changeRequest->setChangeRequestRepository($changeRequestRepository);
        $changeRequest->setChangeRequestManager($changeRequestManager);

        return $changeRequest;
    }

    private function setChangeRequestRepository(?ChangeRequestRepositoryInterface $changeRequestRepository): void
    {
        $this->changeRequestRepository = $changeRequestRepository;
    }

    private function setChangeRequestManager(?ChangeRequestManagerInterface $changeRequestManager): void
    {
        $this->changeRequestManager = $changeRequestManager;
    }

    /**
     * Возвращает заголовок запроса на изменение.
     * Используется для получения текущего заголовка CR в системе.
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Возвращает описание запроса на изменение.
     * Используется для получения подробного описания требований CR.
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Проверяет, активен ли запрос на изменение.
     * Возвращает true, если CR активен и может принимать задачи.
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Переименовывает запрос на изменение.
     * Изменяет заголовок CR с валидацией на пустоту и корректность данных.
     */
    public function rename(string $title): void
    {
        $this->validateAndSetTitle($title);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(ChangeRequestManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
