# Слой Domain

## Назначение

- **Чистая предметная модель** - Entities, Value Objects, Domain Services и контракты (интерфейсы) репозиториев
- **Полная независимость** от инфраструктуры, фреймворков и транспорта
- **Следование принципам DDD** с богатыми доменными моделями и инкапсуляцией бизнес-логики
- **Строгая типизация** с использованием Value Objects для всех данных сущности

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

## Архитектурные принципы

### CQRS (Command Query Responsibility Segregation)
- **Query операции** - через `*RepositoryInterface` (только чтение)
- **Command операции** - через `*ManagerInterface` (только запись)
- **Создание сущностей** - через `*FactoryInterface`
- **Методы менеджера** - возвращают сохраненную сущность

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
final readonly class Client extends AggregateRoot
{
    public function __construct(
        // Идентификатор клиента
        ClientId $id,

        // Имя клиента
        public ClientName $name,

        // Признак активности клиента
        public bool $active = true
    ) {
        parent::__construct(id: $id);
    }

    /**
     * Переименовывает клиента.
     * Возвращает новый экземпляр клиента с измененным именем.
     * Как использовать: $newClient = $client->rename('Новое имя');.
     */
    public function rename(string $name): self
    {
        return self::create(
            id: $this->id->value,
            name: $name,
            active: $this->active
        );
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
    public function save(Client $client): Client;
}

// Создание сущностей
interface ClientFactoryInterface extends FactoryInterface
{
    public function create(string $id, string $name): Client;
}
```

## Правила кодирования

### Общие правила
- **Строгая типизация** - `declare(strict_types=1)` в каждом файле
- **Сущности объявляются как `final`** и могут изменять состояние только через публичные предметные методы; идентификатор `id` всегда `public readonly`
- **Прямой доступ к свойствам** - без методов-геттеров
- **Именованные параметры** - в вызовах методов
- **Конструктор сущности** - Конструктор сущности всегда должен быть приватным. У сущности всегда должен быть публичный статический метод `public static create` (Принимающий на вход преимущественно простые типы данных, а реализации из простых типов создаются Value Objects, которые используются при инстанцировании сущности - `return new self(new ValueObject(...))`)
- **Создание сущностей** - Все сущности всегда должны создаваться только через фабрику
- **Методы менеджера** - Метод `save` менеджера, как и другие методы менеджера по изменению сущности, должны возвращать саму сущность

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
    id: 'client_123',
    name: 'Test Client'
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
$savedClient = $this->clientManager->save(client: $client);
```

### Бизнес-операции (иммутабельные)
```php
$newClient = $client->rename('New Client Name');
$deactivatedClient = $newClient->deactivate();
$savedClient = $this->clientManager->save(client: $deactivatedClient);
```

## Тестирование

### Unit тесты для сущностей
```php
final class ClientTest extends TestCase
{
    public function testCreateClient(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Test Client');

        $this->assertSame('client_test-id', $client->id->value);
        $this->assertSame('Test Client', $client->name->value);
        $this->assertTrue($client->active);
    }

    public function testRenameClient(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Old Name');
        $renamedClient = $client->rename('New Name');

        $this->assertSame('New Name', $renamedClient->name->value);
        $this->assertSame('client_test-id', $renamedClient->id->value);
        $this->assertTrue($renamedClient->active);
    }

    public function testDeactivateClient(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $deactivatedClient = $client->deactivate();

        $this->assertFalse($deactivatedClient->active);
        $this->assertSame('Test Client', $deactivatedClient->name->value);
    }
}
```

### Тестирование Value Objects
```php
final class ClientIdTest extends TestCase
{
    public function testValidClientId(): void
    {
        $clientId = new ClientId('client_test-id');
        $this->assertSame('client_test-id', $clientId->value);
    }

    public function testInvalidClientIdThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new ClientId('invalid_id');
    }
}
```

## Преимущества подхода
1. **Типобезопасность** - использование Value Objects для всех данных
2. **Иммутабельность** - предсказуемое поведение и отсутствие побочных эффектов
3. **Простота** - прямой доступ к свойствам без избыточных геттеров
4. **Чистота** - полное разделение команд и запросов (CQRS)
5. **Тестируемость** - независимость от инфраструктуры
6. **Поддержка DDD** - богатые доменные модели с инкапсулированной бизнес-логикой
7. **Современный PHP** - использование readonly классов, строгой типизации и именованных параметров

