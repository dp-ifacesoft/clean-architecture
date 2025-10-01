<?php

declare(strict_types=1);

namespace App\Domain\Common\Abstracts;

use App\Domain\Common\ValueObject\Identifier;

abstract readonly class AggregateRoot
{
    public function __construct(protected Identifier $id) {}
}
