<?php

declare(strict_types=1);

namespace App\Domain\TaskTracking\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;

final class Task extends AggregateRoot
{
    public readonly string $crId;
    public string $title;
    public ?string $roleAssignmentId; // Optional: task may be created before assignment

    public function __construct(string $id, string $crId, string $title, ?string $roleAssignmentId = null)
    {
        parent::__construct($id);
        $this->crId = self::assertCrId($crId);
        $this->rename($title);
        $this->assignTo($roleAssignmentId);
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ($crId === '') {
            throw new \InvalidArgumentException('CR ID is required');
        }
        return $crId;
    }

    public function rename(string $title): void
    {
        $title = trim($title);
        if ($title === '') {
            throw new \InvalidArgumentException('Task title cannot be empty');
        }
        $this->title = $title;
    }

    public function assignTo(?string $roleAssignmentId): void
    {
        if ($roleAssignmentId !== null) {
            $roleAssignmentId = trim($roleAssignmentId);
            if ($roleAssignmentId === '') {
                $roleAssignmentId = null;
            }
        }
        $this->roleAssignmentId = $roleAssignmentId;
    }

    // Accessors required by tests (compatibility layer)
    public function crId(): string
    {
        return $this->crId;
    }
    public function title(): string
    {
        return $this->title;
    }
    public function roleAssignmentId(): ?string
    {
        return $this->roleAssignmentId;
    }
}
