<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\Common\ValueObject\Identifier;

/**
 * Сущность Исполнителя.
 */
final readonly class Performer extends AggregateRoot
{
    public function __construct(
        Identifier $id,

        /** @param DisplayName $displayName Отображаемое имя исполнителя. */
        public DisplayName $displayName,

        /** @param bool $active Признак активности исполнителя. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Переименовывает исполнителя.
     * Возвращает новый экземпляр исполнителя с измененным именем.
     * Как использовать: $newPerformer = $performer->rename(new DisplayName('Новое имя'));.
     */
    public function rename(DisplayName $displayName): self
    {
        return new self(
            id: $this->id,
            displayName: $displayName,
            active: $this->active
        );
    }

    /**
     * Деактивирует исполнителя.
     * Возвращает новый экземпляр исполнителя с флагом неактивности.
     * Как использовать: $newPerformer = $performer->deactivate();.
     */
    public function deactivate(): self
    {
        return new self(
            id: $this->id,
            displayName: $this->displayName,
            active: false
        );
    }

    /**
     * Активирует исполнителя.
     * Возвращает новый экземпляр исполнителя с флагом активности.
     * Как использовать: $newPerformer = $performer->activate();.
     */
    public function activate(): self
    {
        return new self(
            id: $this->id,
            displayName: $this->displayName,
            active: true
        );
    }
}
