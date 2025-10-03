<?php

declare(strict_types=1);

namespace App\Application\TaskTracking;

use App\Application\Common\Interfaces\CommandUseCaseInterface;
use App\Application\Common\Interfaces\InputInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogManagerInterface;
use App\Domain\TaskTracking\Interfaces\WorkLogRepositoryInterface;
use InvalidArgumentException;
use RuntimeException;

final readonly class ChangeWorkLogTimeUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private WorkLogRepositoryInterface $workLogRepository,
        private WorkLogManagerInterface $workLogManager,
    ) {}

    public function execute(InputInterface $input): void
    {
        if (!$input instanceof ChangeWorkLogTimeInput) {
            throw new InvalidArgumentException('Expected ChangeWorkLogTimeInput.');
        }

        $workLog = $this->workLogRepository->getById(
            id: $input->workLogId
        );

        if (null === $workLog) {
            throw new RuntimeException('WorkLog not found');
        }

        $this->workLogManager->save(
            workLog: $workLog->changeTime(
                minutesSpent: $input->minutesSpent
            )
        );
    }
}
