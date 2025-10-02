<?php

declare(strict_types=1);

namespace App\Domain\Common\Interfaces;

/**
 * Base interface for all domain repositories.
 * Repositories handle query operations (CQRS - Query side).
 */
interface RepositoryInterface
{
    /**
     * Generates next identifier for new entity.
     */
    public function nextId(): string;
}
