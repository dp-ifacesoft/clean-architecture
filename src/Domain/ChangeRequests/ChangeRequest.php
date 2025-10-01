<?php

declare(strict_types=1);

namespace App\Domain\ChangeRequests;

use App\Domain\Common\Abstracts\AggregateRoot;
use App\Domain\ProjectManagement\ProjectId;
use InvalidArgumentException;

final readonly class ChangeRequest extends AggregateRoot
{
    public ProjectId $projectId;
    public string $title;
    public string $description;
    public bool $active;

    public function __construct(ChangeRequestId $id, ProjectId $projectId, string $title, string $description, bool $active = true)
    {
        parent::__construct($id);
        $this->projectId = $projectId;
        $this->validateAndSetTitle($title);
        $this->rewriteDescription($description);
        $this->active = $active;
    }

    public function rewriteDescription(string $description): void
    {
        $this->description = trim($description);
    }

    /**
     * Переименовывает запрос на изменение.
     * Изменяет заголовок CR с валидацией на пустоту и корректность данных.
     */
    public function rename(string $title): void
    {
        $this->validateAndSetTitle($title);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }

    public function activate(): void
    {
        $this->active = true;
    }

    private function validateAndSetTitle(string $title): void
    {
        $title = trim($title);
        if ('' === $title) {
            throw new InvalidArgumentException('Title cannot be empty');
        }
        $this->title = $title;
    }
}
