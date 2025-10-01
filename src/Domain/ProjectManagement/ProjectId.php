<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement;

use App\Domain\Common\ValueObject\Identifier;
use InvalidArgumentException;

/**
 * Идентификатор проекта.
 * Обеспечивает валидацию и иммутабельность идентификаторов проектов.
 */
final readonly class ProjectId extends Identifier
{
    protected function validate(string $value): void
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Project ID cannot be empty');
        }

        if (!str_starts_with($value, 'project_')) {
            throw new InvalidArgumentException('Project ID must start with "project_"');
        }
    }
}
