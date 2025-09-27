<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use RuntimeException;

final class RenameChangeRequestUseCase
{
    public function __construct(
        private readonly ChangeRequestRepositoryInterface $changeRequestRepository,
        private readonly ChangeRequestManagerInterface    $changeRequestManager,
    )
    {
    }

    public function execute(RenameChangeRequestRequest $request): void
    {
        $cr = $this->changeRequestRepository->getById($request->changeRequestId);
        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }
        $cr->rename($request->title);
        $cr->save(manager: $this->changeRequestManager);
    }
}
