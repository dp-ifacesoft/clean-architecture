<?php

declare(strict_types=1);

namespace App\Domain\ProjectManagement\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\ProjectManagement\Interfaces\ProjectFactoryInterface;
use App\Domain\ProjectManagement\Interfaces\ProjectManagerInterface;
use InvalidArgumentException;

final class Project extends AggregateRoot
{
    public readonly string $clientId;
    public string $name;
    public bool $active = true;

    public function __construct(string $id, string $clientId, string $name)
    {
        parent::__construct($id);
        $this->clientId = self::assertClientId($clientId);
        $this->rename($name);
    }

    public static function create(ProjectFactoryInterface $factory, string $clientId, string $name): self
    {
        return $factory->create(clientId: $clientId, name: $name);
    }

    public function rename(string $name): void
    {
        $name = trim($name);
        if ('' === $name) {
            throw new InvalidArgumentException('Project name cannot be empty');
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

    public function save(ProjectManagerInterface $manager): void
    {
        $manager->save($this);
    }

    private static function assertClientId(string $clientId): string
    {
        $clientId = trim($clientId);
        if ('' === $clientId) {
            throw new InvalidArgumentException('Client ID is required');
        }

        return $clientId;
    }
}
