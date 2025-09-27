<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\IdentityAccess\Interfaces\PerformerManagerInterface;
use App\Domain\IdentityAccess\Interfaces\PerformerRepositoryInterface;
use InvalidArgumentException;

final class Performer extends AggregateRoot
{
    private string $displayName;
    private bool $active;
    private ?PerformerRepositoryInterface $performerRepository = null;
    private ?PerformerManagerInterface $performerManager = null;

    private function __construct(string $id, string $displayName, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetDisplayName($displayName);
        $this->active = $active;
    }

    private function validateAndSetDisplayName(string $displayName): void
    {
        $displayName = trim($displayName);
        if ('' === $displayName) {
            throw new InvalidArgumentException('Display name cannot be empty');
        }
        $this->displayName = $displayName;
    }

    /**
     * Создает новый экземпляр исполнителя с внедрением зависимостей.
     * Используется для создания исполнителя с автоматической настройкой репозитория и менеджера.
     */
    public static function create(
        string                        $displayName,
        ?PerformerRepositoryInterface $performerRepository = null,
        ?PerformerManagerInterface    $performerManager = null,
    ): self
    {
        $performer = new self(id: uniqid('performer_', true), displayName: $displayName);
        $performer->setPerformerRepository($performerRepository);
        $performer->setPerformerManager($performerManager);

        return $performer;
    }

    private function setPerformerRepository(?PerformerRepositoryInterface $performerRepository): void
    {
        $this->performerRepository = $performerRepository;
    }

    private function setPerformerManager(?PerformerManagerInterface $performerManager): void
    {
        $this->performerManager = $performerManager;
    }

    public function getDisplayName(): string
    {
        return $this->displayName;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function rename(string $displayName): void
    {
        $this->validateAndSetDisplayName($displayName);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(PerformerManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
