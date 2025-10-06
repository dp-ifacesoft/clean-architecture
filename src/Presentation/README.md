# Слой Presentation

## Назначение

- **Взаимодействие с пользователем** - веб-интерфейс для всех операций над сущностями
- **Отображение данных** - HTML-формат с использованием Bootstrap 5
- **Форматирование данных** - преобразование ModelView в HTML для отображения
- **Обработка пользовательского ввода** - валидация и форматирование данных для передачи в Application слой

## Структура слоя

```
src/Presentation/
├── Common/
│   ├── Interfaces/
│   │   └── ViewInterface.php            # Базовый интерфейс для всех представлений
│   ├── LayoutView.php                   # Базовый шаблон с навигацией
│   └── HomeView.php                     # Главная страница
├── ClientManagement/                    # Представления клиентов
├── ProjectManagement/                   # Представления проектов
├── ChangeRequests/                      # Представления запросов на изменения
├── IdentityAccess/                      # Представления исполнителей и ролей
├── Billing/                            # Представления ставок
└── TaskTracking/                       # Представления задач и записей о работе
```

## Архитектурные принципы

### ViewInterface Pattern
- **Единый интерфейс** - все представления реализуют `ViewInterface`
- **Метод render** - принимает ModelView объекты из Application слоя
- **Возврат HTML** - преобразование данных в HTML для отображения

### Bootstrap 5 Framework
- **Responsive дизайн** - адаптация под все устройства
- **Современный UI** - карточки, таблицы, формы и алерты
- **Навигационная панель** - быстрый доступ ко всем разделам

### ModelView Integration
- **Типизированные данные** - работа с объектами ModelView вместо массивов
- **Строгая типизация** - проверка типов через instanceof
- **Безопасность** - автоматическое HTML escaping

## Ключевые особенности

### Структура представления
```php
final readonly class ClientsView implements ClientsViewInterface
{
    /**
     * Рендерит представление клиентов.
     * @param CreateClientModelView|ListClientsModelView|object $model Модель представления с данными клиентов
     */
    public function render(object $model): string
    {
        $msg = '';
        if (property_exists($model, 'error')) {
            $msg = '<div class="alert alert-danger">' . htmlspecialchars($model->error) . '</div>';
        } elseif (property_exists($model, 'success')) {
            $msg = '<div class="alert alert-success">' . htmlspecialchars($model->success) . '</div>';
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
```

### ModelView Integration
- **Типизированные данные** - работа с объектами ModelView вместо массивов
- **Строгая типизация** - проверка типов через instanceof
- **Безопасность** - автоматическое HTML escaping
- **Автоматический рендеринг** - через ModelViewListener для kernel.view события

### ViewInterface
```php
/**
 * Базовый интерфейс для всех представлений в Presentation слое.
 * Как использовать: реализовать в конкретных представлениях для рендеринга HTML.
 */
interface ViewInterface
{
    /**
     * Рендерит представление с данными ModelView.
     * @param object $model Объект ModelView с данными для отображения
     * @return string HTML код представления
     */
    public function render(object $model): string;
}
```

### LayoutView
```php
final readonly class LayoutView
{
    /**
     * Рендерит базовый шаблон с навигацией и контентом.
     * @param string $title Заголовок страницы
     * @param string $content HTML контент страницы
     */
    public function render(string $title, string $content): string
    {
        return <<<HTML
            <!DOCTYPE html>
            <html lang="ru">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>{$title}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            </head>
            <body>
                <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                    <div class="container">
                        <a class="navbar-brand" href="/">Clean Architecture</a>
                        <div class="navbar-nav">
                            <a class="nav-link" href="/clients">Клиенты</a>
                            <a class="nav-link" href="/projects">Проекты</a>
                            <a class="nav-link" href="/change-requests">Запросы на изменения</a>
                            <a class="nav-link" href="/performers">Исполнители</a>
                            <a class="nav-link" href="/rates">Ставки</a>
                        </div>
                    </div>
                </nav>
                {$content}
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
            </body>
            </html>
            HTML;
    }
}
```

## Правила кодирования

### Общие правила
- **Строгая типизация** - `declare(strict_types=1)` в каждом файле
- **Readonly классы** - все классы объявляются как `final readonly class`
- **Именованные параметры** - в вызовах методов и конструкторах
- **Комментарии на русском** - для всех методов и свойств

### Представления
- **Реализация ViewInterface** - все представления реализуют соответствующий ViewInterface
- **Работа с ModelView** - метод render принимает объекты ModelView
- **HTML escaping** - все пользовательские данные экранируются через htmlspecialchars
- **Bootstrap структура** - использование карточек, таблиц и форм Bootstrap 5
- **Responsive дизайн** - адаптивная верстка для всех устройств

### Формы
- **POST запросы** - все формы используют метод POST
- **Валидация** - обязательные поля помечены required
- **Обработка ошибок** - отображение алертов для ошибок и успешных операций
- **Безопасность** - защита от XSS через HTML escaping

### Таблицы
- **Отображение списков** - таблицы для всех коллекций сущностей
- **Состояние сущностей** - отображение статуса активности
- **Пустые состояния** - сообщения при отсутствии данных

## Примеры использования

### Рендеринг представления клиентов
```php
$clientsView = new ClientsView();
$modelView = new ListClientsModelView(
    clients: $clients->toArray()
);

$content = $clientsView->render($modelView);
$layoutView = new LayoutView();

return $layoutView->render(
    title: 'Клиенты',
    content: $content
);
```

### Рендеринг формы создания
```php
$clientsView = new ClientsView();
$modelView = new CreateClientModelView(
    id: 'client_123',
    name: 'Test Client',
    active: true
);

$content = $clientsView->render($modelView);
```

### Обработка ошибок
```php
$clientsView = new ClientsView();
$modelView = new class {
    public string $error = 'Ошибка валидации: имя клиента не может быть пустым';
};

$content = $clientsView->render($modelView);
```

## Интеграция с Infrastructure

### Контроллеры
- **Возврат ModelView** - контроллеры возвращают ModelView объекты
- **Инжекция ViewInterface** - использование интерфейсов представлений
- **Без сессий** - чистая архитектура без глобального состояния

### Маршрутизация
- **HTTP запросы** - все операции через POST/GET запросы
- **RESTful подход** - логичные URL для CRUD операций
- **Обработка ошибок** - возврат ModelView с ошибками

## Тестирование

### Unit тесты для представлений
```php
final class ClientsViewTest extends TestCase
{
    private ClientsView $view;

    protected function setUp(): void
    {
        $this->view = new ClientsView();
    }

    public function testRenderListClients(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $modelView = new ListClientsModelView(
            clients: [$client]
        );

        $result = $this->view->render($modelView);

        $this->assertStringContainsString('Test Client', $result);
        $this->assertStringContainsString('client_test-id', $result);
    }

    public function testRenderCreateClient(): void
    {
        $modelView = new CreateClientModelView(
            id: 'client_new-id',
            name: 'New Client',
            active: true
        );

        $result = $this->view->render($modelView);

        $this->assertStringContainsString('New Client', $result);
        $this->assertStringContainsString('client_new-id', $result);
    }

    public function testRenderError(): void
    {
        $modelView = new class {
            public string $error = 'Validation error';
        };

        $result = $this->view->render($modelView);

        $this->assertStringContainsString('alert-danger', $result);
        $this->assertStringContainsString('Validation error', $result);
    }
}
```

### Unit тесты для LayoutView
```php
final class LayoutViewTest extends TestCase
{
    private LayoutView $layoutView;

    protected function setUp(): void
    {
        $this->layoutView = new LayoutView();
    }

    public function testRenderLayout(): void
    {
        $content = '<h1>Test Content</h1>';

        $result = $this->layoutView->render('Test Page', $content);

        $this->assertStringContainsString('Test Page', $result);
        $this->assertStringContainsString('Test Content', $result);
        $this->assertStringContainsString('navbar', $result);
        $this->assertStringContainsString('bootstrap', $result);
    }
}
```

## Преимущества подхода

1. **Чистота архитектуры** - четкое разделение ответственности между слоями
2. **Типобезопасность** - строгая типизация через ModelView объекты
3. **Тестируемость** - легкое тестирование представлений через ModelView
4. **Безопасность** - автоматическое HTML escaping для всех пользовательских данных
5. **Современный UI** - использование Bootstrap 5 для профессионального интерфейса
6. **Responsive дизайн** - адаптация под все устройства и экраны
7. **Производительность** - чистый PHP без шаблонизаторов
8. **Интеграция с Symfony** - использование современных возможностей фреймворка
9. **Отсутствие сессий** - чистая архитектура без глобального состояния
