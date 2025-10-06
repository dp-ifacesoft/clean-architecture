<?php

declare(strict_types=1);

namespace App\Presentation\ProjectManagement;

use App\Application\ProjectManagement\Interfaces\ProjectsViewInterface;
use App\Application\ProjectManagement\ListProjectsModelView;
use App\Application\ProjectManagement\ProjectModelView;

/**
 * Представление для работы с проектами.
 * Отображает формы для создания, переименования и деактивации проектов.
 */
final readonly class ProjectsView implements ProjectsViewInterface
{
    /**
     * Рендерит представление проектов.
     *
     * @param ListProjectsModelView|object|ProjectModelView $model Модель представления с данными проектов
     */
    public function render(object $model): string
    {
        $msg = '';
        if (property_exists($model, 'error')) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif (property_exists($model, 'success')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        } elseif (property_exists($model, 'updated')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->updated) . '</div>';
        } elseif ($model instanceof ProjectModelView) {
            $msg = '<div class="alert alert-success">Created project #' . htmlspecialchars($model->id) . ' — ' . htmlspecialchars($model->name) . '</div>';
        }

        $projectsRows = '';
        if ($model instanceof ListProjectsModelView) {
            foreach ($model->projects as $project) {
                $projectsRows .= '<tr>'
                    . '<td>' . htmlspecialchars($project->id->value) . '</td>'
                    . '<td>' . htmlspecialchars($project->clientId->value) . '</td>'
                    . '<td>' . htmlspecialchars($project->name->value) . '</td>'
                    . '<td>' . ($project->active ? 'Да' : 'Нет') . '</td>'
                    . '</tr>';
            }
        }
        if ('' === $projectsRows) {
            $projectsRows = '<tr><td colspan="4"><i>Проектов пока нет</i></td></tr>';
        }

        $clientsOptions = '';
        if ($model instanceof ListProjectsModelView) {
            foreach ($model->clients as $client) {
                $clientsOptions .= '<option value="' . htmlspecialchars($client->id->value) . '">'
                    . htmlspecialchars($client->name->value) . '</option>';
            }
        }

        return <<<HTML
            <div class="container">
                <h1>Проекты</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать проект</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/projects/create">
                                    <div class="mb-3">
                                        <label class="form-label">Клиент</label>
                                        <select class="form-control" name="clientId" required>
                                            <option value="">Выберите клиента</option>
                                            {$clientsOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Название проекта</label>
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
                                <h3>Переименовать проект</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/projects/rename">
                                    <div class="mb-3">
                                        <label class="form-label">ID проекта</label>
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
                                <h3>Деактивировать проект</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/projects/deactivate">
                                    <div class="mb-3">
                                        <label class="form-label">ID проекта</label>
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
                                <h3>Все проекты</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ID клиента</th>
                                            <th>Название</th>
                                            <th>Активен</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$projectsRows}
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
