# Слой Domain

## Назначение

- **Чистая предметная модель** - Entities, Value Objects, Domain Services и контракты (интерфейсы) репозиториев
- **Полная независимость** от инфраструктуры, фреймворков и транспорта
- **Следование принципам DDD** с богатыми доменными моделями и инкапсуляцией бизнес-логики
- **Строгая типизация** с использованием Value Objects для всех идентификаторов

## Структура слоя

```
src/Domain/
├── Common/
│   ├── Abstracts/
│   │   └── AggregateRoot.php          # Базовый класс для всех агрегатов
│   ├── Interfaces/
│   │   ├── FactoryInterface.php       # Базовый интерфейс фабрик
│   │   ├── ManagerInterface.php       # Базовый интерфейс менеджеров
│   │   └── RepositoryInterface.php    # Базовый интерфейс репозиториев
│   └── ValueObject/
│       ├── Identifier.php             # Абстрактный класс для идентификаторов
│       └── DateRange.php              # Value Object для диапазона дат
├── ClientManagement/                   # Управление клиентами
├── ProjectManagement/                  # Управление проектами
├── ChangeRequests/                     # Запросы на изменения
├── IdentityAccess/                     # Исполнители и роли
├── Billing/                           # Тарификация и ставки
└── TaskTracking/                      # Учет времени и задачи
```

## Ограниченные контексты

### ClientManagement - управление клиентами
- **Entity**: `Client`
- **Value Objects**: `ClientId`
- **Interfaces**:
  - `ClientRepositoryInterface` - операции чтения
  - `ClientFactoryInterface` - создание клиентов
  - `ClientManagerInterface` - операции сохранения

### ProjectManagement - проекты клиентов
- **Entity**: `Project`
- **Value Objects**: `ProjectId`
- **Interfaces**:
  - `ProjectRepositoryInterface`
  - `ProjectFactoryInterface`
  - `ProjectManagerInterface`

### ChangeRequests - изменения в проекте
- **Entity**: `ChangeRequest`
- **Value Objects**: `ChangeRequestId`
- **Interfaces**:
  - `ChangeRequestRepositoryInterface`
  - `ChangeRequestFactoryInterface`
  - `ChangeRequestManagerInterface`

### IdentityAccess - исполнители и роли
- **Entities**: `Performer`, `Role`, `RoleAssignment`
- **Value Objects**: `PerformerId`, `RoleId`, `RoleAssignmentId`
- **Interfaces**: Репозитории, фабрики и менеджеры для каждой сущности

### Billing - ставки для ролей
- **Entity**: `Rate`
- **Value Objects**: `RateId`
- **Interfaces**:
  - `RateRepositoryInterface`
  - `RateFactoryInterface`
  - `RateManagerInterface`

### TaskTracking - задачи и записи времени
- **Entities**: `Task`, `WorkLog`
- **Value Objects**: `TaskId`, `WorkLogId`
- **Interfaces**: Репозитории, фабрики и менеджеры для каждой сущности

## Архитектурные принципы

### CQRS (Command Query Responsibility Segregation)
- **Query операции** - через `*RepositoryInterface` (только чтение)
- **Command операции** - через `*ManagerInterface` (только запись)
- **Создание сущностей** - через `*FactoryInterface`

### Value Objects
- **Идентификаторы** - все сущности используют Value Objects для идентификаторов
- **Иммутабельность** - все Value Objects являются `readonly`
- **Валидация** - валидация в конструкторах Value Objects

### Богатые доменные модели
- **Прямой доступ к свойствам** - без методов-геттеров (`$entity->property`)
- **Инкапсуляция бизнес-логики** - методы для операций над сущностью
- **Readonly классы** - все сущности должны объявляться как `final readonly class`, свойства-данные должны быть с модификатором `public`, свойства-сервисы должны быть с модификатором `private`

## Ключевые особенности

### Структура сущностей
```php
final class Client extends AggregateRoot
{
    // public readonly Identifier $id; // унаследовано от AggregateRoot
    public string $name;
    public bool $active;

    public function __construct(ClientId $id, string $name, bool $active = true)
    {
        parent::__construct(id: $id);
        $this->validateAndSetName(name: $name);
        $this->active = $active;
    }

    public function rename(string $name): void
    {
        $this->validateAndSetName(name: $name);
    }

    public function deactivate(): void
    {
        $this->active = false;
    }
}
```

### Value Objects для идентификаторов
```php
final readonly class ClientId extends Identifier
{
    protected function validate(string $value): void
    {
        $value = trim($value);
        if ('' === $value) {
            throw new InvalidArgumentException('Client ID cannot be empty');
        }
        if (!str_starts_with($value, 'client_')) {
            throw new InvalidArgumentException('Client ID must start with "client_"');
        }
    }
}
```

### Интерфейсы CQRS
```php
// Query операции
interface ClientRepositoryInterface extends RepositoryInterface
{
    public function getById(ClientId $id): ?Client;
}

// Command операции
interface ClientManagerInterface extends ManagerInterface
{
    public function save(Client $client): void;
}

// Создание сущностей
interface ClientFactoryInterface extends FactoryInterface
{
    public function create(ClientId $id, string $name): Client;
}
```

## Правила кодирования

### Общие правила
- **Строгая типизация** - `declare(strict_types=1)` в каждом файле
- **Сущности объявляются как `final`** и могут изменять состояние только через публичные предметные методы; идентификатор `id` всегда `public readonly`
- **Прямой доступ к свойствам** - без методов-геттеров
- **Именованные параметры** - в вызовах методов

### Валидация
- **Value Objects** - содержат всю валидацию для своих данных
- **Сущности** - содержат валидацию для своих инвариантов
- **Исключения** - доменные исключения с предметными сообщениями

### Зависимости
- **Нет зависимостей** на инфраструктуру, фреймворки или внешние библиотеки
- **Только доменные типы** - в интерфейсах репозиториев и менеджеров

## Инварианты и бизнес-правила

### Client
- Имя клиента не может быть пустым
- Клиент может быть активирован/деактивирован

### Project
- Название проекта не может быть пустым
- Проект связан с клиентом через `ClientId`

### ChangeRequest
- Заголовок CR не может быть пустым
- CR связан с проектом через `ProjectId`

### Task
- Заголовок задачи не может быть пустым
- Задача связана с CR через `ChangeRequestId`

### WorkLog
- Время работы должно быть положительным
- Запись связана с задачей через `TaskId` и исполнителем через `PerformerId`

### Rate
- Ставка должна быть положительной
- Валюта должна быть указана
- Ставка связана с ролью через `RoleId` и CR через `ChangeRequestId`

## Примеры использования

### Создание сущности через фабрику
```php
$client = $this->clientFactory->create(
    id: new ClientId('client_123'),
    name: new ClientName('Test Client')
);
```

### Получение сущности через репозиторий
```php
$client = $this->clientRepository->getById(new ClientId('client_123'));
if ($client) {
    echo $client->name->value; // Прямой доступ к свойству Value Object
}
```

### Сохранение сущности через менеджер
```php
$this->clientManager->save(client: $client);
```

### Бизнес-операции (иммутабельные)
```php
$newClient = $client->rename(new ClientName('New Client Name'));
$deactivatedClient = $newClient->deactivate();
$this->clientManager->save(client: $deactivatedClient);
```

## Преимущества подхода
1. **Типобезопасность** - использование Value Objects для всех данных
2. **Иммутабельность** - предсказуемое поведение и отсутствие побочных эффектов
3. **Простота** - прямой доступ к свойствам без избыточных геттеров
4. **Чистота** - полное разделение команд и запросов (CQRS)
5. **Тестируемость** - независимость от инфраструктуры
6. **Поддержка DDD** - богатые доменные модели с инкапсулированной бизнес-логикой

