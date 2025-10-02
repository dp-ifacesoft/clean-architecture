<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;

/**
 * Сущность Исполнителя.
 */
final readonly class Performer extends AggregateRoot
{
    private function __construct(
        PerformerId $id,

        /** @param PerformerName $name Отображаемое имя исполнителя. */
        public PerformerName $name,

        /** @param bool $active Признак активности исполнителя. */
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Создает нового исполнителя.
     * Принимает простые типы данных и создает Value Objects внутри метода.
     * Как использовать: $performer = Performer::create(id: 'performer_123', name: 'John Doe');.
     */
    public static function create(string $id, string $name, bool $active = true): self
    {
        return new self(
            id: new PerformerId($id),
            name: new PerformerName($name),
            active: $active
        );
    }

    /**
     * Переименовывает исполнителя.
     * Возвращает новый экземпляр исполнителя с измененным именем.
     * Как использовать: $newPerformer = $performer->rename('Новое имя');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
            name: $name,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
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
        return self::create(
            id: $this->id->value,
            name: $this->name->value,
            active: true
        );
    }
}
