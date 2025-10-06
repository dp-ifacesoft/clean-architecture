<?php

declare(strict_types=1);

namespace App\Presentation\IdentityAccess;

use App\Application\IdentityAccess\CreatePerformerModelView;
use App\Application\IdentityAccess\Interfaces\PerformersViewInterface;
use App\Application\IdentityAccess\ListPerformersModelView;

/**
 * Представление для работы с исполнителями.
 * Отображает формы для создания исполнителей.
 */
final readonly class PerformersView implements PerformersViewInterface
{
    /**
     * Рендерит представление исполнителей.
     *
     * @param CreatePerformerModelView|ListPerformersModelView|object $model Модель представления с данными исполнителей
     */
    public function render(object $model): string
    {
        $msg = '';
        if (property_exists($model, 'error')) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif (property_exists($model, 'success')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        } elseif ($model instanceof CreatePerformerModelView) {
            $msg = '<div class="alert alert-success">Created performer #' . htmlspecialchars($model->id) . ' — ' . htmlspecialchars($model->name) . '</div>';
        }

        $performersRows = '';
        if ($model instanceof ListPerformersModelView) {
            foreach ($model->performers as $performer) {
                $performersRows .= '<tr>'
                    . '<td>' . htmlspecialchars($performer->id->value) . '</td>'
                    . '<td>' . htmlspecialchars($performer->name->value) . '</td>'
                    . '<td>' . ($performer->active ? 'Да' : 'Нет') . '</td>'
                    . '</tr>';
            }
        }
        if ('' === $performersRows) {
            $performersRows = '<tr><td colspan="3"><i>Исполнителей пока нет</i></td></tr>';
        }

        return <<<HTML
            <div class="container">
                <h1>Исполнители</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать исполнителя</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/performers/create">
                                    <div class="mb-3">
                                        <label class="form-label">Имя исполнителя</label>
                                        <input type="text" class="form-control" name="name" required />
                                    </div>
                                    <button type="submit" class="btn btn-primary">Создать</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Переименовать исполнителя</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/performers/rename">
                                    <div class="mb-3">
                                        <label class="form-label">ID исполнителя</label>
                                        <input type="text" class="form-control" name="id" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Новое имя</label>
                                        <input type="text" class="form-control" name="name" required />
                                    </div>
                                    <button type="submit" class="btn btn-warning">Переименовать</button>
                                </form>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h3>Деактивировать исполнителя</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/performers/deactivate">
                                    <div class="mb-3">
                                        <label class="form-label">ID исполнителя</label>
                                        <input type="text" class="form-control" name="id" required />
                                    </div>
                                    <button type="submit" class="btn btn-danger">Деактивировать</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3>Все исполнители</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Имя</th>
                                            <th>Активен</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$performersRows}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            HTML;
    }
}
