<?php

declare(strict_types=1);

namespace App\Presentation\Common\Interfaces;

/**
 * Базовый интерфейс для всех представлений в Presentation слое.
 * Как использовать: реализовать в конкретных представлениях для рендеринга HTML.
 */
interface ViewInterface
{
    /**
     * Рендерит представление с данными ModelView.
     *
     * @param object $model Объект ModelView с данными для отображения
     *
     * @return string HTML код представления
     */
    public function render(object $model): string;
}
