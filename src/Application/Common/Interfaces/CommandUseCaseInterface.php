<?php

declare(strict_types=1);

namespace App\Application\Common\Interfaces;

/**
 * Контракт командного use-case: выполняет действие без возвращаемого значения.
 * Использование: имплементируется классами UseCase, которые изменяют состояние системы.
 */
interface CommandUseCaseInterface
{
    /**
     * Выполняет команду приложения.
     * Как использовать: передать входной DTO с параметрами команды.
     */
    public function execute(InputInterface $input): void;
}
