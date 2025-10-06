<?php

declare(strict_types=1);

namespace App\Presentation\ClientManagement;

use App\Application\ClientManagement\CreateClientModelView;
use App\Application\ClientManagement\Interfaces\ClientsViewInterface;
use App\Application\ClientManagement\ListClientsModelView;

/**
 * Представление для работы с клиентами.
 * Отображает формы для создания, переименования и деактивации клиентов.
 */
final readonly class ClientsView implements ClientsViewInterface
{
    /**
     * Рендерит представление клиентов.
     *
     * @param CreateClientModelView|ListClientsModelView|object $model Модель представления с данными клиентов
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
        } elseif ($model instanceof CreateClientModelView) {
            $msg = '<div class="alert alert-success">Created client #' . htmlspecialchars($model->id) . ' — ' . htmlspecialchars($model->name) . '</div>';
        }

        $clientsRows = '';
        if ($model instanceof ListClientsModelView) {
            foreach ($model->clients as $client) {
                $clientsRows .= '<tr>'
                    . '<td>' . htmlspecialchars($client->id->value) . '</td>'
                    . '<td>' . htmlspecialchars($client->name->value) . '</td>'
                    . '<td>' . ($client->active ? 'Да' : 'Нет') . '</td>'
                    . '</tr>';
            }
        }
        if ('' === $clientsRows) {
            $clientsRows = '<tr><td colspan="3"><i>Клиентов пока нет</i></td></tr>';
        }

        return <<<HTML
            <div class="container">
                <h1>Клиенты</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать клиента</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/clients/create">
                                    <div class="mb-3">
                                        <label class="form-label">Имя клиента</label>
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
                                <h3>Переименовать клиента</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/clients/rename">
                                    <div class="mb-3">
                                        <label class="form-label">ID клиента</label>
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
                                <h3>Деактивировать клиента</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/clients/deactivate">
                                    <div class="mb-3">
                                        <label class="form-label">ID клиента</label>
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
                                <h3>Все клиенты</h3>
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
                                        {$clientsRows}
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
