<?php

declare(strict_types=1);

namespace App\Domain\Common\Abstracts;

abstract class AggregateRoot
{
    public function __construct(protected readonly string $id)
    {
    }

    public function id(): string
    {
        return $this->id;
    }
}
