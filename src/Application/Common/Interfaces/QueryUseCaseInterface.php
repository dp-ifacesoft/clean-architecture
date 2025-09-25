<?php

declare(strict_types=1);

namespace App\Application\Common\Interfaces;

/**
 * Контракт запросного use-case: выполняет получение данных и возвращает Output DTO.
 * Использование: имплементируется классами UseCase, которые возвращают модель представления.
 */
interface QueryUseCaseInterface
{
    /**
     * Выполняет запрос приложения.
     * Как использовать: передать входной DTO; в ответ получить Output DTO.
     */
    public function execute(InputInterface $input): OutputInterface;
}
