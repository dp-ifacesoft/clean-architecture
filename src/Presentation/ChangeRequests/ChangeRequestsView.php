<?php

declare(strict_types=1);

namespace App\Presentation\ChangeRequests;

use App\Application\ChangeRequests\ChangeRequestModelView;
use App\Application\ChangeRequests\Interfaces\ChangeRequestsViewInterface;
use App\Application\ChangeRequests\ListChangeRequestsModelView;

/**
 * Представление для работы с запросами на изменения.
 * Отображает формы для создания, переименования и деактивации CR.
 */
final readonly class ChangeRequestsView implements ChangeRequestsViewInterface
{
    /**
     * Рендерит представление запросов на изменения.
     *
     * @param ChangeRequestModelView|ListChangeRequestsModelView|object $model Модель представления с данными CR
     */
    public function render(object $model): string
    {
        $msg = '';
        if (property_exists($model, 'error')) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif (property_exists($model, 'success')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        } elseif ($model instanceof ChangeRequestModelView) {
            $msg = '<div class="alert alert-success">Created change request #' . htmlspecialchars($model->id) . ' — ' . htmlspecialchars($model->name) . '</div>';
        }

        $changeRequestsRows = '';
        if ($model instanceof ListChangeRequestsModelView) {
            foreach ($model->changeRequests as $changeRequest) {
                $changeRequestsRows .= '<tr>'
                    . '<td>' . htmlspecialchars($changeRequest->id->value) . '</td>'
                    . '<td>' . htmlspecialchars($changeRequest->projectId->value) . '</td>'
                    . '<td>' . htmlspecialchars($changeRequest->name->value) . '</td>'
                    . '<td>' . htmlspecialchars($changeRequest->description) . '</td>'
                    . '<td>' . ($changeRequest->active ? 'Да' : 'Нет') . '</td>'
                    . '</tr>';
            }
        }
        if ('' === $changeRequestsRows) {
            $changeRequestsRows = '<tr><td colspan="5"><i>Запросов на изменения пока нет</i></td></tr>';
        }

        $projectsOptions = '';
        if ($model instanceof ListChangeRequestsModelView) {
            foreach ($model->projects as $project) {
                $projectsOptions .= '<option value="' . htmlspecialchars($project->id->value) . '">'
                    . htmlspecialchars($project->name->value) . '</option>';
            }
        }

        return <<<HTML
            <div class="container">
                <h1>Запросы на изменения</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать запрос на изменения</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/change-requests/create">
                                    <div class="mb-3">
                                        <label class="form-label">Проект</label>
                                        <select class="form-control" name="projectId" required>
                                            <option value="">Выберите проект</option>
                                            {$projectsOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Название запроса</label>
                                        <input type="text" class="form-control" name="name" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Описание</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Создать</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Переименовать запрос</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/change-requests/rename">
                                    <div class="mb-3">
                                        <label class="form-label">ID запроса</label>
                                        <input type="text" class="form-control" name="id" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Новое название</label>
                                        <input type="text" class="form-control" name="name" required />
                                    </div>
                                    <button type="submit" class="btn btn-warning">Переименовать</button>
                                </form>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h3>Деактивировать запрос</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/change-requests/deactivate">
                                    <div class="mb-3">
                                        <label class="form-label">ID запроса</label>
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
                                <h3>Все запросы на изменения</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ID проекта</th>
                                            <th>Название</th>
                                            <th>Описание</th>
                                            <th>Активен</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$changeRequestsRows}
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
