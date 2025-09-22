<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;

final class Client extends AggregateRoot
{
    public string $name;
    public bool $active = true;

    public function __construct(string $id, string $name)
    {
        parent::__construct($id);
        $this->rename($name);
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new \InvalidArgumentException('Client name cannot be empty');
        }
        $this->name = $name;
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }
}
