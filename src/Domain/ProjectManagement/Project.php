<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectRepositoryInterface;
use InvalidArgumentException;

final class Project extends AggregateRoot
{
    public readonly string $clientId;
    private string $name;
    private bool $active;
    private ?ProjectRepositoryInterface $projectRepository = null;
    private ?ProjectManagerInterface $projectManager = null;

    private function __construct(string $id, string $clientId, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->clientId = self::assertClientId($clientId);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    private static function assertClientId(string $clientId): string
    {
        $clientId = trim($clientId);
        if ('' === $clientId) {
            throw new InvalidArgumentException('Client ID is required');
        }

        return $clientId;
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Project name cannot be empty');
        }
        $this->name = $name;
    }

    /**
     * Создает новый экземпляр проекта с внедрением зависимостей.
     * Используется для создания проекта с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                      $clientId,
        string                      $name,
        ?ProjectRepositoryInterface $projectRepository = null,
        ?ProjectManagerInterface    $projectManager = null,
    ): self
    {
        $project = new self(id: uniqid('project_', true), clientId: $clientId, name: $name);
        $project->setProjectRepository($projectRepository);
        $project->setProjectManager($projectManager);

        return $project;
    }

    private function setProjectRepository(?ProjectRepositoryInterface $projectRepository): void
    {
        $this->projectRepository = $projectRepository;
    }

    private function setProjectManager(?ProjectManagerInterface $projectManager): void
    {
        $this->projectManager = $projectManager;
    }

    /**
     * Возвращает название проекта.
     * Используется для получения текущего названия проекта в системе.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Проверяет, активен ли проект.
     * Возвращает true, если проект активен и может принимать новые задачи.
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Переименовывает проект.
     * Изменяет название проекта с валидацией на пустоту и корректность данных.
     */
    public function rename(string $name): void
    {
        $this->validateAndSetName($name);
    }

    /**
     * Деактивирует проект.
     * Устанавливает статус неактивного, что исключает проект из активной работы.
     */
    public function deactivate(): void
    {
        $this->active = false;
    }

    /**
     * Активирует проект.
     * Устанавливает статус активного, что позволяет проекту принимать новые задачи.
     */
    public function activate(): void
    {
        $this->active = true;
    }

    /**
     * Сохраняет проект через менеджер.
     * Делегирует операцию сохранения проекта переданному менеджеру для персистентности.
     */
    public function save(ProjectManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
