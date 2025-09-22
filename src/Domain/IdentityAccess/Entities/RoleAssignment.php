<?php

declare(strict_types=1);

namespace App\Domain\IdentityAccess\Entities;

use App\Domain\Common\Abstracts\AggregateRoot;
use InvalidArgumentException;

final class RoleAssignment extends AggregateRoot
{
    public readonly string $crId; // ChangeRequest ID
    public readonly string $performerId;
    public readonly string $roleId;

    public function __construct(string $id, string $crId, string $performerId, string $roleId)
    {
        parent::__construct($id);
        $this->crId = self::assertCrId($crId);
        $this->performerId = self::assertPerformerId($performerId);
        $this->roleId = self::assertRoleId($roleId);
    }

    private static function assertCrId(string $crId): string
    {
        $crId = trim($crId);
        if ('' === $crId) {
            throw new InvalidArgumentException('CR ID is required');
        }

        return $crId;
    }

    private static function assertPerformerId(string $performerId): string
    {
        $performerId = trim($performerId);
        if ('' === $performerId) {
            throw new InvalidArgumentException('Performer ID is required');
        }

        return $performerId;
    }

    private static function assertRoleId(string $roleId): string
    {
        $roleId = trim($roleId);
        if ('' === $roleId) {
            throw new InvalidArgumentException('Role ID is required');
        }

        return $roleId;
    }
}
