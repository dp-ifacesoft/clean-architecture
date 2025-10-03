<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestManagerInterface;
use App\Domain\ChangeRequests\Interfaces\ChangeRequestRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

/**
 * Use-case деактивации запроса на изменение.
 * Как использовать: вызвать execute() с DeactivateChangeRequestInput.
 */
final readonly class DeactivateChangeRequestUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ChangeRequestRepositoryInterface $changeRequestRepository,
        private ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    /**
     * Деактивирует запрос на изменение, если он существует, и сохраняет изменения.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof DeactivateChangeRequestInput) {
            throw new InvalidArgumentException('Expected DeactivateChangeRequestInput.');
        }

        $cr = $this->changeRequestRepository->getById(
            id: $input->changeRequestId
        );

        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }

        $this->changeRequestManager->save(
            changeRequest: $cr->deactivate()
        );
    }
}
