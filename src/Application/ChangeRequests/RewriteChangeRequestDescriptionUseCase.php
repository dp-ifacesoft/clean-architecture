<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\ChangeRequestId;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use RuntimeException;

final class RewriteChangeRequestDescriptionUseCase
{
    public function __construct(
        private readonly ChangeRequestRepositoryInterface $changeRequestRepository,
        private readonly ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    public function execute(RewriteChangeRequestDescriptionRequest $request): void
    {
        $crId = new ChangeRequestId($request->changeRequestId);
        $cr = $this->changeRequestRepository->getById($crId);
        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }
        $newCr = $cr->rewriteDescription($request->description);
        $this->changeRequestManager->save(changeRequest: $newCr);
    }
}
