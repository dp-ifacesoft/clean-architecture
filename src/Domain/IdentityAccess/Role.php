<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final readonly class Role extends AggregateRoot
{
    public string $name;
    public bool $active;

    public function __construct(RoleId $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    public function rename(string $name): void
    {
        $this->validateAndSetName($name);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Role name cannot be empty');
        }
        $this->name = $name;
    }
}
