<?php

declare(strict_types=1);

namespace App\Presentation\TaskTracking;

use App\Application\TaskTracking\Interfaces\TasksViewInterface;
use App\Application\TaskTracking\ListTasksModelView;
use InvalidArgumentException;

/**
 * Представление для работы с задачами.
 * Отображает формы для создания и переименования задач.
 */
final readonly class TasksView implements TasksViewInterface
{
    /**
     * Рендерит представление задач.
     *
     * @param object $model Объект с данными для рендеринга
     */
    public function render(object $model): string
    {
        if (!$model instanceof ListTasksModelView) {
            throw new InvalidArgumentException('Expected ListTasksModelView instance');
        }

        $msg = '';
        if ($model->error) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif ($model->success) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        }

        $tasksRows = '';
        foreach ($model->tasks as $task) {
            $tasksRows .= '<tr>'
                . '<td>' . htmlspecialchars($task->id) . '</td>'
                . '<td>' . htmlspecialchars($task->crId) . '</td>'
                . '<td>' . htmlspecialchars($task->name) . '</td>'
                . '<td>' . ($task->roleAssignmentId ? 'Да' : 'Нет') . '</td>'
                . '</tr>';
        }
        if ('' === $tasksRows) {
            $tasksRows = '<tr><td colspan="4"><i>Задач пока нет</i></td></tr>';
        }

        $changeRequestsOptions = '';
        foreach ($model->changeRequests as $changeRequest) {
            $changeRequestsOptions .= '<option value="' . htmlspecialchars($changeRequest['id']) . '">'
                . htmlspecialchars($changeRequest['name']) . '</option>';
        }

        return <<<HTML
            <div class="container">
                <h1>Задачи</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать задачу</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/tasks/create">
                                    <div class="mb-3">
                                        <label class="form-label">Запрос на изменения</label>
                                        <select class="form-control" name="changeRequestId" required>
                                            <option value="">Выберите запрос</option>
                                            {$changeRequestsOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Название задачи</label>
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
                                <h3>Переименовать задачу</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/tasks/rename">
                                    <div class="mb-3">
                                        <label class="form-label">ID задачи</label>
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
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3>Все задачи</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ID запроса</th>
                                            <th>Название</th>
                                            <th>Активна</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$tasksRows}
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
