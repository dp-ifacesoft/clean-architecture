<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use RuntimeException;

final class RewriteChangeRequestDescriptionUseCase
{
    public function __construct(
        private readonly ChangeRequestRepositoryInterface $changeRequestRepository,
        private readonly ChangeRequestManagerInterface    $changeRequestManager,
    )
    {
    }

    public function execute(RewriteChangeRequestDescriptionRequest $request): void
    {
        $cr = $this->changeRequestRepository->getById($request->changeRequestId);
        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }
        $cr->rewriteDescription($request->description);
        $cr->save(manager: $this->changeRequestManager);
    }
}
