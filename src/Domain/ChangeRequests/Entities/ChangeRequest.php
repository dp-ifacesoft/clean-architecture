<?php

namespace App\Domain\ChangeRequests\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;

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

    private static function assertProjectId(string $projectId): string
    {
        $projectId = trim($projectId);
        if ($projectId === '') {
            throw new \InvalidArgumentException('Project ID is required');
        }
        return $projectId;
    }

    public function rename(string $title): void
    {
        $title = trim($title);
        if ($title === '') {
            throw new \InvalidArgumentException('Title cannot be empty');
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
}
