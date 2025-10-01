<?php

declare(strict_types=1);

namespace App\Domain\Common\ValueObject;

/**
 * Базовый класс для идентификаторов доменных сущностей.
 * Обеспечивает иммутабельность и валидацию идентификаторов.
 */
abstract readonly class Identifier
{
    public function __construct(public string $value)
    {
        $this->validate($value);
    }

    public function __toString(): string
    {
        return $this->value;
    }

    /**
     * Сравнивает идентификаторы по значению.
     */
    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    /**
     * Валидирует значение идентификатора.
     * Бросает исключение, если идентификатор не соответствует требованиям.
     */
    abstract protected function validate(string $value): void;
}
