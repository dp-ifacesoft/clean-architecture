# Слой Infrastructure

## Назначение

- **Реализация внешних зависимостей** - репозитории, менеджеры, фабрики, контроллеры, представления
- **Интеграция с фреймворками** - Symfony для HTTP, APCu для хранения данных
- **Адаптеры для внешних систем** - преобразование данных между доменной моделью и внешними системами
- **Следование принципу Dependency Inversion** - реализация интерфейсов Domain и Application слоев

## Структура слоя

```
src/Infrastructure/
├── Common/
│   ├── Abstracts/
│   │   └── ApcuRepository.php              # Базовый класс для APCu репозиториев
│   ├── ModelViewListener.php               # Обработчик kernel.view события
│   └── DashboardController.php             # Контроллер главной страницы
├── InMemory/
│   ├── ClientManagement/                   # InMemory реализации для клиентов
│   ├── ProjectManagement/                  # InMemory реализации для проектов
│   ├── ChangeRequests/                     # InMemory реализации для CR
│   ├── IdentityAccess/                     # InMemory реализации для исполнителей
│   ├── Billing/                           # InMemory реализации для ставок
│   └── TaskTracking/                      # InMemory реализации для задач
├── ClientManagement/                       # Контроллеры и презентаторы клиентов
├── ProjectManagement/                      # Контроллеры и презентаторы проектов
├── ChangeRequests/                         # Контроллеры и презентаторы CR
├── IdentityAccess/                         # Контроллеры и презентаторы исполнителей
├── Billing/                               # Контроллеры и презентаторы ставок
└── TaskTracking/                          # Контроллеры и презентаторы задач
```

## Архитектурные принципы

### Dependency Inversion
- **Реализация интерфейсов** - все классы реализуют интерфейсы из Domain и Application слоев
- **Инжекция через интерфейсы** - контроллеры зависят только от интерфейсов
- **Адаптеры для внешних систем** - преобразование данных между доменной моделью и внешними системами

### CQRS Implementation
- **Query операции** - через `*Repository` (реализация `*RepositoryInterface`)
- **Command операции** - через `*Manager` (реализация `*ManagerInterface`)
- **Создание сущностей** - через `*Factory` (реализация `*FactoryInterface`)

### APCu Storage
- **In-memory хранилище** - использование APCu для хранения данных
- **Ключ хранения** - `get_class($entity) . '_' . $entity->id->value`
- **Сериализация** - хранение сериализованных объектов

## Ключевые особенности

### Структура контроллера
```php
#[Route('/projects/create', name: 'projects_create', methods: ['POST'])]
final readonly class CreateProjectController
{
    public function __construct(
        private CreateProjectUseCase $createProjectUseCase,
        private ProjectsViewInterface $projectsView,
    ) {}

    public function __invoke(CreateProjectInputInterface $createProjectInput): ProjectModelViewInterface
    {
        return $this->createProjectUseCase->execute($createProjectInput);
    }
}
```

### APCu репозиторий
```php
final readonly class ClientRepository implements ClientRepositoryInterface
{
    public function __construct(
        private ApcuRepository $apcuRepository,
    ) {}

    public function getById(string $id): ?Client
    {
        return $this->apcuRepository->get(
            key: Client::class . '_' . $id
        );
    }

    public function findAll(): ClientCollection
    {
        $clients = $this->apcuRepository->getAllByPrefix(
            prefix: Client::class . '_'
        );

        return new ClientCollection($clients);
    }

    public function nextId(): string
    {
        return 'client_' . uniqid();
    }
}
```

### APCu менеджер
```php
final readonly class ClientManager implements ClientManagerInterface
{
    public function __construct(
        private ApcuRepository $apcuRepository,
    ) {}

    public function save(Client $client): Client
    {
        $this->apcuRepository->set(
            key: Client::class . '_' . $client->id->value,
            value: $client
        );

        return $client;
    }
}
```

### Фабрика сущностей
```php
final readonly class ClientFactory implements ClientFactoryInterface
{
    public function create(string $id, string $name): Client
    {
        return Client::create(
            id: $id,
            name: $name
        );
    }
}
```

### ViewInterface
```php
/**
 * Интерфейс для представления клиентов в Infrastructure слое.
 * Как использовать: инжектировать в контроллеры для доступа к представлению клиентов.
 */
interface ClientsViewInterface extends ClientsViewInterface
{
}
```

## Правила кодирования

### Общие правила
- **Строгая типизация** - `declare(strict_types=1)` в каждом файле
- **Readonly классы** - все классы объявляются как `final readonly class`
- **Именованные параметры** - в вызовах методов и конструкторах
- **Прямой доступ к свойствам** - без методов-геттеров
- **Комментарии на русском** - для всех методов и свойств

### Контроллеры
- **Один метод __invoke** - единственный публичный метод в контроллере
- **Зависимости через интерфейсы** - инжекция только интерфейсов UseCase и View
- **Входные InputInterface параметры** - использование InputInterface в __invoke через Symfony Value Resolver
- **Возврат ModelViewInterface** - контроллеры возвращают ModelViewInterface из UseCase
- **Без прямой работы с репозиториями** - только через UseCase
- **Без сессий** - не используются сессии Symfony и глобальная переменная $_SESSION

### Репозитории и менеджеры
- **APCu хранилище** - использование ApcuRepository для всех операций
- **Ключ хранения** - `get_class($entity) . '_' . $entity->id->value`
- **Сериализация** - автоматическая сериализация объектов
- **Иммутабельность** - возврат новых объектов при операциях

### Фабрики
- **Создание через статические методы** - вызов `Entity::create()`
- **Валидация через Value Objects** - создание Value Objects из простых типов
- **Иммутабельность** - возврат новых сущностей

### ViewInterface
- **Расширение Presentation интерфейсов** - все Infrastructure ViewInterface расширяют Presentation ViewInterface
- **Инжекция в контроллеры** - использование только через интерфейсы

## Примеры использования

### Получение сущности через репозиторий
```php
$clientRepository = new ClientRepository(
    apcuRepository: $apcuRepository
);

$client = $clientRepository->getById('client_123');
```

### Сохранение сущности через менеджер
```php
$clientManager = new ClientManager(
    apcuRepository: $apcuRepository
);

$savedClient = $clientManager->save(client: $client);
```

### Создание сущности через фабрику
```php
$clientFactory = new ClientFactory();

$client = $clientFactory->create(
    id: 'client_123',
    name: 'Test Client'
);
```

## Тестирование

### Unit тесты для репозиториев
```php
final class ClientRepositoryTest extends TestCase
{
    private ClientRepository $repository;
    private ApcuRepository $apcuRepository;

    protected function setUp(): void
    {
        $this->apcuRepository = new ApcuRepository();
        $this->repository = new ClientRepository($this->apcuRepository);
    }

    public function testGetByIdReturnsClient(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Test Client');

        $this->apcuRepository->set(
            key: Client::class . '_client_test-id',
            value: $client
        );

        $result = $this->repository->getById('client_test-id');

        $this->assertSame($client, $result);
    }

    public function testGetByIdReturnsNullForNonExistentClient(): void
    {
        $result = $this->repository->getById('client_non-existent');

        $this->assertNull($result);
    }
}
```

### Unit тесты для менеджеров
```php
final class ClientManagerTest extends TestCase
{
    private ClientManager $manager;
    private ApcuRepository $apcuRepository;

    protected function setUp(): void
    {
        $this->apcuRepository = new ApcuRepository();
        $this->manager = new ClientManager($this->apcuRepository);
    }

    public function testSaveStoresClient(): void
    {
        $client = Client::create(id: 'client_test-id', name: 'Test Client');

        $result = $this->manager->save($client);

        $this->assertSame($client, $result);
        $this->assertSame(
            $client,
            $this->apcuRepository->get(Client::class . '_client_test-id')
        );
    }
}
```

### Unit тесты для контроллеров
```php
final class CreateClientControllerTest extends TestCase
{
    private CreateClientController $controller;
    /** @var CreateClientUseCase&\PHPUnit\Framework\MockObject\MockObject */
    private CreateClientUseCase $createClientUseCase;
    /** @var ClientsViewInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientsViewInterface $clientsView;

    protected function setUp(): void
    {
        $this->createClientUseCase = $this->createMock(CreateClientUseCase::class);
        $this->clientsView = $this->createMock(ClientsViewInterface::class);

        $this->controller = new CreateClientController(
            createClientUseCase: $this->createClientUseCase,
            clientsView: $this->clientsView
        );
    }

    public function testInvokeReturnsModelView(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );

        $this->createClientUseCase
            ->expects($this->once())
            ->method('execute')
            ->with($input)
            ->willReturn($modelView)
        ;

        $result = $this->controller->__invoke($input);

        $this->assertSame($modelView, $result);
    }
}
```

## Улучшения и нововведения

### Базовый класс ApcuRepository
- **Централизованная работа с APCu** - единый класс для всех операций с хранилищем
- **Типобезопасные методы** - `get()`, `set()`, `getAllByPrefix()`, `delete()`, `clearByPrefix()`
- **Автоматическая сериализация** - прозрачное преобразование объектов

### Value Resolver для *InputInterface
- **Автоматическое преобразование** - автоматическое создание Input объектов из Symfony Value Resolver
- **Типобезопасность** - строгая типизация через конкретные Input классы
- **Интеграция с Symfony** - использование ValueResolverInterface для автоматического внедрения

### ModelViewListener для kernel.view события
- **Автоматический рендеринг** - автоматическое преобразование ModelView в HTML ответ c помощью представления с использованием twig
- **Типобезопасность** - строгая типизация через конкретные ModelView объекты
- **Интеграция с Symfony** - обработка события kernel.view для преобразования ответов

### Улучшенные InMemory реализации
- **Наследование от ApcuRepository** - устранение дублирования кода
- **Строгая типизация** - использование строковых идентификаторов вместо Value Objects для репозиториев
- **Современный PHP** - использование readonly классов и именованных параметров

## Преимущества подхода

1. **Чистота архитектуры** - четкое разделение ответственности между слоями
2. **Типобезопасность** - строгая типизация через интерфейсы и DTO
3. **Тестируемость** - легкое мокирование зависимостей через интерфейсы
4. **Поддержка CQRS** - разделение командных и запросных операций
5. **Гибкость** - легкая замена реализации хранилища
6. **Производительность** - использование APCu для быстрого доступа к данным
7. **Современный PHP** - использование readonly классов, строгой типизации и именованных параметров
8. **Интеграция с Symfony** - использование современных возможностей фреймворка
9. **Отсутствие сессий** - чистая архитектура без глобального состояния
10. **Улучшенная структура** - централизованное управление APCu операциями
11. **Строгая валидация** - использование `instanceof` для проверки типов в UseCases
12. **Упрощенные контроллеры** - минимальные зависимости и фокус на UseCase вызовах
