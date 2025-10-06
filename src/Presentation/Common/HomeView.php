<?php

declare(strict_types=1);

namespace App\Presentation\Common;

use App\Application\Common\Interfaces\HomeViewInterface;
use App\Presentation\Common\Interfaces\ViewInterface;

/**
 * Представление главной страницы.
 * Отображает общую информацию о системе и быстрые ссылки.
 */
final readonly class HomeView implements HomeViewInterface, ViewInterface
{
    /**
     * Рендерит главную страницу.
     *
     * @param object $model Объект ModelView (может быть пустым)
     */
    public function render(object $model): string
    {
        return <<<'HTML'
            <div class="container">
                <div class="jumbotron bg-light p-5 rounded mt-4">
                    <h1 class="display-4">Система учета времени</h1>
                    <p class="lead">Профессиональная система для учета рабочего времени, основанная на принципах Clean Architecture и Domain-Driven Design.</p>
                    <hr class="my-4">
                    <p>Система поддерживает полный цикл учета времени: от клиентов и проектов до задач и записей о работе.</p>
                </div>

                <div class="row mt-5">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Клиенты</h5>
                                <p class="card-text">Управление клиентами и организациями</p>
                                <a href="/clients" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Проекты</h5>
                                <p class="card-text">Создание и управление проектами клиентов</p>
                                <a href="/projects" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Запросы на изменения</h5>
                                <p class="card-text">Управление запросами на изменения в проектах</p>
                                <a href="/change-requests" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Задачи</h5>
                                <p class="card-text">Создание и управление задачами</p>
                                <a href="/tasks" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Записи о работе</h5>
                                <p class="card-text">Учет времени по задачам</p>
                                <a href="/work-logs" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Исполнители</h5>
                                <p class="card-text">Управление исполнителями и ролями</p>
                                <a href="/performers" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 offset-md-3">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title">Ставки</h5>
                                <p class="card-text">Управление ставками и тарификацией</p>
                                <a href="/rates" class="btn btn-primary">Перейти</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3>Архитектурные принципы</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Clean Architecture</h5>
                                        <ul>
                                            <li>Слоистая архитектура (Domain, Application, Infrastructure, Presentation)</li>
                                            <li>Независимость от фреймворков и инфраструктуры</li>
                                            <li>Строгая типизация и иммутабельность</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Domain-Driven Design</h5>
                                        <ul>
                                            <li>Богатые доменные модели</li>
                                            <li>Ограниченные контексты</li>
                                            <li>Value Objects для всех данных</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h5>CQRS</h5>
                                        <ul>
                                            <li>Разделение команд и запросов</li>
                                            <li>Repository для query операций</li>
                                            <li>Manager для command операций</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Современный PHP</h5>
                                        <ul>
                                            <li>PHP 8.4 с readonly классами</li>
                                            <li>Строгая типизация</li>
                                            <li>Именованные параметры</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            HTML;
    }
}
