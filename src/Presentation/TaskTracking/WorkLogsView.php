<?php

declare(strict_types=1);

namespace App\Presentation\TaskTracking;

use App\Application\TaskTracking\Interfaces\WorkLogsViewInterface;
use App\Application\TaskTracking\ListWorkLogsModelView;
use InvalidArgumentException;

/**
 * Представление для работы с записями о работе.
 * Отображает формы для создания записей о работе.
 */
final readonly class WorkLogsView implements WorkLogsViewInterface
{
    /**
     * Рендерит представление записей о работе.
     *
     * @param object $model Объект с данными для рендеринга
     */
    public function render(object $model): string
    {
        if (!$model instanceof ListWorkLogsModelView) {
            throw new InvalidArgumentException('Expected ListWorkLogsModelView instance');
        }

        $msg = '';
        if ($model->error) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif ($model->success) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        }

        $workLogsRows = '';
        foreach ($model->workLogs as $workLog) {
            $hours = $workLog->minutesSpent / 60;
            $workLogsRows .= '<tr>'
                . '<td>' . htmlspecialchars($workLog->id) . '</td>'
                . '<td>' . htmlspecialchars($workLog->taskId) . '</td>'
                . '<td>' . htmlspecialchars($workLog->performerId) . '</td>'
                . '<td>' . htmlspecialchars((string) $hours) . '</td>'
                . '<td>' . htmlspecialchars($workLog->description) . '</td>'
                . '</tr>';
        }
        if ('' === $workLogsRows) {
            $workLogsRows = '<tr><td colspan="5"><i>Записей о работе пока нет</i></td></tr>';
        }

        $tasksOptions = '';
        foreach ($model->tasks as $task) {
            $tasksOptions .= '<option value="' . htmlspecialchars($task['id']) . '">'
                . htmlspecialchars($task['name']) . '</option>';
        }

        $performersOptions = '';
        foreach ($model->performers as $performer) {
            $performersOptions .= '<option value="' . htmlspecialchars($performer['id']) . '">'
                . htmlspecialchars($performer['name']) . '</option>';
        }

        return <<<HTML
            <div class="container">
                <h1>Записи о работе</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать запись о работе</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/work-logs/create">
                                    <div class="mb-3">
                                        <label class="form-label">Задача</label>
                                        <select class="form-control" name="taskId" required>
                                            <option value="">Выберите задачу</option>
                                            {$tasksOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Исполнитель</label>
                                        <select class="form-control" name="performerId" required>
                                            <option value="">Выберите исполнителя</option>
                                            {$performersOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Количество часов</label>
                                        <input type="number" class="form-control" name="hours" step="0.5" min="0.5" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Описание работы</label>
                                        <textarea class="form-control" name="description" rows="3"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Создать</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3>Все записи о работе</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ID задачи</th>
                                            <th>ID исполнителя</th>
                                            <th>Часы</th>
                                            <th>Описание</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$workLogsRows}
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
