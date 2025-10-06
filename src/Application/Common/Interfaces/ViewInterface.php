<?php

declare(strict_types=1);

namespace App\Application\Common\Interfaces;

/**
 * Базовый интерфейс для всех представлений.
 * Как использовать: реализовать метод render для рендеринга данных в HTML-формат.
 */
interface ViewInterface
{
    /**
     * Рендерит представление с переданными данными.
     * Как использовать: передать ModelView с данными, на выходе получить HTML-строку.
     */
    public function render(object $model): string;
}
