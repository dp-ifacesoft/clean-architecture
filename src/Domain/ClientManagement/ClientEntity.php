<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

use App\Domain\ClientManagement\Interfaces\ClientFactoryInterface;
use App\Domain\ClientManagement\Interfaces\ClientManagerInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class ClientEntity extends AggregateRoot
{
    private string $name;
    private bool $active;

    public function __construct(string $id, string $name, bool $active = true)
    {
        parent::__construct($id);
        $this->validateAndSetName($name);
        $this->active = $active;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public static function create(ClientFactoryInterface $factory, string $name): self
    {
        return $factory->create($name);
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

    public function save(ClientManagerInterface $manager): void
    {
        $manager->save($this);
    }

    private function validateAndSetName(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Client name cannot be empty');
        }
        $this->name = $name;
    }
}
