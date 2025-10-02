<?php

declare(strict_types=1);

namespace App\Domain\Common\Abstracts;

use App\Domain\Common\ValueObject\Identifier;

/**
 * Базовый агрегат корня доменной модели.
 * Должен содержать общий для всех сущностей идентификатор.
 */
abstract readonly class AggregateRoot
{
    public function __construct(
        // Уникальный идентификатор агрегата. Неизменяемое значение.
        public Identifier $id
    ) {}
}
