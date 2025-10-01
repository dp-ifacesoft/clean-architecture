<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess;

use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final readonly class Performer extends AggregateRoot
{
    public string $displayName;
    public bool $active;

    public function __construct(PerformerId $id, string $displayName, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetDisplayName($displayName);
        $this->active = $active;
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

    private function validateAndSetDisplayName(string $displayName): void
    {
        $displayName = trim($displayName);
        if ('' === $displayName) {
            throw new InvalidArgumentException('Display name cannot be empty');
        }
        $this->displayName = $displayName;
    }
}
