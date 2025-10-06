<?php

declare(strict_types=1);

namespace App\Application\IdentityAccess\Interfaces;

use App\Application\IdentityAccess\CreatePerformerModelView;
use App\Domain\IdentityAccess\Performer;

/**
 * Презентер для создания исполнителя.
 * Преобразует доменную сущность Performer в модель представления CreatePerformerModelView.
 */
interface CreatePerformerPresenterInterface
{
    /**
     * Преобразует доменную сущность Performer в модель представления.
     *
     * @param Performer $performer Доменная сущность исполнителя
     *
     * @return CreatePerformerModelView Модель представления для отображения
     */
    public function present(Performer $performer): CreatePerformerModelView;
}
