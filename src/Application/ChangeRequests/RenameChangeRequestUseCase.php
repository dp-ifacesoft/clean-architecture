<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\ChangeRequestTitle;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use RuntimeException;

final class RenameChangeRequestUseCase
{
    public function __construct(
        private readonly ChangeRequestRepositoryInterface $changeRequestRepository,
        private readonly ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    public function execute(RenameChangeRequestRequest $request): void
    {
        $crId = new ChangeRequestId($request->changeRequestId);
        $cr = $this->changeRequestRepository->getById($crId);
        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }
        $newCr = $cr->rename(new ChangeRequestTitle($request->title));
        $this->changeRequestManager->save(changeRequest: $newCr);
    }
}
