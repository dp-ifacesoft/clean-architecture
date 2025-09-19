<?php

namespace App\Domain\IdentityAccess\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;

final class Performer extends AggregateRoot
{
    public string $displayName;

    public function __construct(string $id, string $displayName)
    {
        parent::__construct($id);
        $this->rename($displayName);
    }

    public function rename(string $displayName): void
    {
        $displayName = trim($displayName);
        if ($displayName === '') {
            throw new \InvalidArgumentException('Display name cannot be empty');
        }
        $this->displayName = $displayName;
    }
}
