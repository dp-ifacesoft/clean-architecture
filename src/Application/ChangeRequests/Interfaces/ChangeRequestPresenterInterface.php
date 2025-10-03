<?php

declare(strict_types=1);

namespace App\Application\ChangeRequests\Interfaces;

use App\Application\ChangeRequests\ChangeRequestModelView;
use App\Domain\ChangeRequests\ChangeRequest;

interface ChangeRequestPresenterInterface
{
    public function present(ChangeRequest $changeRequest): ChangeRequestModelView;
}
