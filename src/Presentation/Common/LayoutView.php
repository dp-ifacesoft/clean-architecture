<?php

declare(strict_types=1);

namespace App\Presentation\Common;

use App\Application\Common\Interfaces\LayoutViewInterface;
use App\Presentation\Common\Interfaces\ViewInterface;
use InvalidArgumentException;

/**
 * Базовый шаблон для всех страниц.
 * Содержит общую структуру HTML и стили Bootstrap.
 */
final readonly class LayoutView implements LayoutViewInterface, ViewInterface
{
    /**
     * Рендерит базовый шаблон с навигацией и Bootstrap.
     *
     * @param object $model Объект с полями name и content
     */
    public function render(object $model): string
    {
        if (!property_exists($model, 'name') || !property_exists($model, 'content')) {
            throw new InvalidArgumentException('Model must have name and content properties');
        }

        $name = htmlspecialchars($model->name);
        $content = $model->content;

        return <<<HTML
            <!doctype html>
            <html lang="ru">
            <head>
              <meta charset="utf-8"/>
              <meta name="viewport" content="width=device-width, initial-scale=1"/>
              <title>{$name} - Система учета времени</title>
              <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
              <style>
                .navbar-brand {
                    font-weight: bold;
                }
                .card {
                    margin-bottom: 1rem;
                }
                .table th {
                    background-color: #f8f9fa;
                }
              </style>
            </head>
            <body>
            <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
              <div class="container">
                <a class="navbar-brand" href="/">Система учета времени</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                  <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                  <ul class="navbar-nav">
                    <li class="nav-item">
                      <a class="nav-link" href="/">Главная</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/clients">Клиенты</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/projects">Проекты</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/change-requests">Запросы на изменения</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/tasks">Задачи</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/work-logs">Записи о работе</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/performers">Исполнители</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="/rates">Ставки</a>
                    </li>
                  </ul>
                </div>
              </div>
            </nav>

            <main>
              {$content}
            </main>

            <footer class="bg-light mt-5 py-3">
              <div class="container text-center">
                <p class="mb-0">&copy; 2024 Система учета времени. Clean Architecture + DDD</p>
              </div>
            </footer>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            </body>
            </html>
            HTML;
    }
}
