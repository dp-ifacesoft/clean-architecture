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
 * Use-case переименования запроса на изменения (CR).
 * Как использовать: вызвать execute() с RenameChangeRequestInput.
 */
final readonly class RenameChangeRequestUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ChangeRequestRepositoryInterface $changeRequestRepository,
        private ChangeRequestManagerInterface $changeRequestManager,
    ) {}

    /**
     * Переименовывает запрос на изменения, если он существует, и сохраняет изменения.
     * Использование: передать DTO с идентификатором CR и новым названием.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof RenameChangeRequestInput) {
            throw new InvalidArgumentException('Expected RenameChangeRequestInput.');
        }

        $cr = $this->changeRequestRepository->getById(
            id: $input->changeRequestId
        );

        if (null === $cr) {
            throw new RuntimeException('Change request not found');
        }

        $this->changeRequestManager->save(
            changeRequest: $cr->rename(
                name: $input->name
            )
        );
    }
}
