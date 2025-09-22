<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests\Entities;

use App\Domain\ChangeRequests\Interfaces\ChangeRequestFactoryInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class ChangeRequest extends AggregateRoot
{
    public readonly string $projectId;
    public string $title;
    public string $description;
    public bool $active = true;

    public function __construct(string $id, string $projectId, string $title, string $description)
    {
        parent::__construct($id);
        $this->projectId = self::assertProjectId($projectId);
        $this->rename($title);
        $this->rewriteDescription($description);
    }

    public static function create(ChangeRequestFactoryInterface $factory, string $projectId, string $title, string $description): self
    {
        return $factory->create(projectId: $projectId, title: $title, description: $description);
    }

    public function rename(string $title): void
    {
        $title = trim($title);
        if ('' === $title) {
            throw new InvalidArgumentException('Title cannot be empty');
        }
        $this->title = $title;
    }

    public function rewriteDescription(string $description): void
    {
        $this->description = trim($description);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    public function save(ChangeRequestManagerInterface $manager): void
    {
        $manager->save($this);
    }

    private static function assertProjectId(string $projectId): string
    {
        $projectId = trim($projectId);
        if ('' === $projectId) {
            throw new InvalidArgumentException('Project ID is required');
        }

        return $projectId;
    }
}
