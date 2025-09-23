<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use InvalidArgumentException;

final class RoleEntity
{
    public readonly string $id;
    public string $name;

    public function __construct(string $id, string $name)
    {
        $id = trim($id);
        if ('' === $id) {
            throw new InvalidArgumentException('Role ID is required');
        }
        $this->id = $id;
        $this->rename($name);
    }

    public function id(): string
    {
        return $this->id;
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Role name cannot be empty');
        }
        $this->name = $name;
    }
}
