<?php

declare(strict_types=1);

namespace App\Presentation\Billing;

use App\Application\Billing\CreateRateModelView;
use App\Application\Billing\Interfaces\RatesViewInterface;
use App\Application\Billing\ListRatesModelView;

/**
 * Представление для работы со ставками.
 * Отображает формы для создания ставок.
 */
final readonly class RatesView implements RatesViewInterface
{
    /**
     * Рендерит представление ставок.
     *
     * @param CreateRateModelView|ListRatesModelView|object $model Модель представления с данными ставок
     */
    public function render(object $model): string
    {
        $msg = '';
        if (property_exists($model, 'error')) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif (property_exists($model, 'success')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
        } elseif ($model instanceof CreateRateModelView) {
            $msg = '<div class="alert alert-success">Created rate #' . htmlspecialchars($model->id) . ' — ' . htmlspecialchars((string) $model->amount) . ' ' . htmlspecialchars($model->currency) . '</div>';
        }

        $ratesRows = '';
        if ($model instanceof ListRatesModelView) {
            foreach ($model->rates as $rate) {
                $ratesRows .= '<tr>'
                    . '<td>' . htmlspecialchars($rate->id->value) . '</td>'
                    . '<td>' . htmlspecialchars($rate->roleId->value) . '</td>'
                    . '<td>' . htmlspecialchars($rate->crId->value) . '</td>'
                    . '<td>' . htmlspecialchars((string) ($rate->amountCentsPerHour / 100)) . '</td>'
                    . '<td>' . htmlspecialchars($rate->currency->value) . '</td>'
                    . '</tr>';
            }
        }
        if ('' === $ratesRows) {
            $ratesRows = '<tr><td colspan="5"><i>Ставок пока нет</i></td></tr>';
        }

        $rolesOptions = '';
        if ($model instanceof ListRatesModelView) {
            foreach ($model->roles as $role) {
                $rolesOptions .= '<option value="' . htmlspecialchars($role->id->value) . '">'
                    . htmlspecialchars($role->name->value) . '</option>';
            }
        }

        $changeRequestsOptions = '';
        if ($model instanceof ListRatesModelView) {
            foreach ($model->changeRequests as $changeRequest) {
                $changeRequestsOptions .= '<option value="' . htmlspecialchars($changeRequest->id->value) . '">'
                    . htmlspecialchars($changeRequest->name->value) . '</option>';
            }
        }

        return <<<HTML
            <div class="container">
                <h1>Ставки</h1>
                {$msg}

                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Создать ставку</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="/rates/create">
                                    <div class="mb-3">
                                        <label class="form-label">Роль</label>
                                        <select class="form-control" name="roleId" required>
                                            <option value="">Выберите роль</option>
                                            {$rolesOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Запрос на изменения</label>
                                        <select class="form-control" name="changeRequestId" required>
                                            <option value="">Выберите запрос</option>
                                            {$changeRequestsOptions}
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Сумма</label>
                                        <input type="number" class="form-control" name="amount" step="0.01" min="0" required />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Валюта</label>
                                        <select class="form-control" name="currency" required>
                                            <option value="">Выберите валюту</option>
                                            <option value="USD">USD</option>
                                            <option value="EUR">EUR</option>
                                            <option value="RUB">RUB</option>
                                        </select>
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
                                <h3>Все ставки</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>ID роли</th>
                                            <th>ID запроса</th>
                                            <th>Сумма</th>
                                            <th>Валюта</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {$ratesRows}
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
