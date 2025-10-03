<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

final readonly class RewriteChangeRequestDescriptionUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ChangeRequestRepositoryInterface $changeRequestRepository,
        private ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    public function execute(InputInterface $input): void
    {
        if (!$input instanceof RewriteChangeRequestDescriptionInput) {
            throw new InvalidArgumentException('Expected RewriteChangeRequestDescriptionInput.');
        }

        $cr = $this->changeRequestRepository->getById(
            id: $input->changeRequestId
        );

        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }

        $this->changeRequestManager->save(
            changeRequest: $cr->rewriteDescription(
                description: $input->description
            )
        );
    }
}
