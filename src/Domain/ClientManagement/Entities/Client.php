<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Entities;

use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class Client extends AggregateRoot
{
    public string $name;
    public bool $active = true;

    public function __construct(string $id, string $name)
    {
        parent::__construct($id);
        $this->rename($name);
    }

    public static function create(ClientFactoryInterface $factory, string $name): self
    {
        return $factory->create($name);
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Client name cannot be empty');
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

    public function save(ClientManagerInterface $manager): void
    {
        $manager->save($this);
    }
}
