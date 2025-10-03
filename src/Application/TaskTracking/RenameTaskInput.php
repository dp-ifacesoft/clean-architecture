<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\InputInterface;

/**
 * DTO-запрос для переименования задачи.
 * Как использовать: передать экземпляр в use-case; поля id, name содержат идентификатор и новое имя.
 */
final readonly class RenameTaskInput implements InputInterface
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}
}
