# Слой Application

## Назначение

- **Координация сценариев использования** - Use Cases, оркестрация доменных объектов, определение транзакционных границ
- **Следование CQRS** - четкое разделение командных и запросных операций
- **Полная независимость** от инфраструктуры, фреймворков и транспорта
- **Типобезопасность** - строгая типизация через DTO и контракты

## Структура слоя

```
src/Application/
├── Common/
│   └── Interfaces/
│       ├── CommandUseCaseInterface.php    # Базовый интерфейс командных use-case
│       ├── QueryUseCaseInterface.php      # Базовый интерфейс запросных use-case
│       ├── InputInterface.php             # Маркер для входных DTO
│       └── OutputInterface.php            # Маркер для выходных DTO
├── ClientManagement/                       # Управление клиентами
├── ProjectManagement/                      # Управление проектами
├── ChangeRequests/                         # Запросы на изменения
├── IdentityAccess/                         # Исполнители и роли
├── Billing/                               # Тарификация и ставки
└── TaskTracking/                          # Учет времени и задачи
```

## Архитектурные принципы

### CQRS (Command Query Responsibility Segregation)
- **Командные операции** - через `CommandUseCaseInterface` (возвращают `void`)
- **Запросные операции** - через `QueryUseCaseInterface` (возвращают `OutputInterface`)
- **Входные данные** - через `InputInterface` (DTO с валидацией)
- **Выходные данные** - через `OutputInterface` (DTO для Presentation слоя)

### Use Case Pattern
- **Один Use Case = одна операция** - каждый use case отвечает за одну бизнес-операцию
- **Оркестрация доменных объектов** - координация между фабриками, репозиториями и менеджерами
- **Транзакционные границы** - границы транзакций определяются на уровне use case

### Dependency Inversion
- **Инжекция только интерфейсов** - use cases зависят только от интерфейсов Domain слоя
- **Презентаторы для преобразования** - преобразование доменных сущностей в DTO через презентаторы

## Ключевые особенности

### Структура Use Case
```php
final readonly class CreateClientUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ClientFactoryInterface $clientFactory,
        private ClientManagerInterface $clientManager,
        private CreateClientPresenterInterface $createClientPresenter,
    ) {}

    /**
     * Создает клиента через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        if (!$input instanceof CreateClientInput) {
            throw new InvalidArgumentException('Expected CreateClientInput.');
        }

        return $this->createClientPresenter->present(
            client: $this->clientManager->save(
                client: $this->clientFactory->create(
                    id: $this->clientRepository->nextId(),
                    name: $input->name
                )
            )
        );
    }
}
```

### Input DTO
```php
/**
 * DTO-запрос для создания клиента.
 * Как использовать: передать экземпляр в use-case; поле name содержит имя клиента.
 */
final readonly class CreateClientInput implements InputInterface
{
    /**
     * Имя клиента для создания.
     */
    public function __construct(
        public string $name,
    ) {}
}
```

### Output DTO (ModelView)
```php
/**
 * DTO-ответ с данными клиента для презентационного слоя.
 * Как использовать: возвращается из запросных use-case и напрямую передается во View.
 */
final readonly class CreateClientModelView implements OutputInterface
{
    /**
     * Идентификатор клиента в строковом формате.
     */
    public function __construct(
        public string $id,
        /** Имя клиента. */
        public string $name,
        /** Флаг активности клиента. */
        public bool $active,
    ) {}
}
```

### Презентаторы
```php
interface CreateClientPresenterInterface
{
    public function present(Client $client): CreateClientModelView;
}
```

### Интерфейсы Use Case
```php
interface CreateClientUseCaseInterface
{
    /**
     * Создает нового клиента в системе.
     * Как использовать: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(CreateClientInput $input): CreateClientModelView;
}
```

## Правила кодирования

### Общие правила
- **Строгая типизация** - `declare(strict_types=1)` в каждом файле
- **Readonly классы** - все DTO и use cases объявляются как `final readonly class`
- **Именованные параметры** - в вызовах методов и конструкторах
- **Прямой доступ к свойствам** - без методов-геттеров для DTO
- **Комментарии на русском** - для всех методов и свойств

### Use Case правила
- **Один метод execute** - единственный публичный метод в use case
- **Типизированные зависимости** - инжекция только интерфейсов Domain слоя
- **Оркестрация доменных объектов** - координация фабрик, репозиториев и менеджеров
- **Исключения** - обработка бизнес-ошибок через доменные исключения

### DTO правила
- **Input DTO** - суффикс `Input`, реализует `InputInterface`
- **Output DTO** - суффикс `ModelView`, реализует `OutputInterface`
- **Readonly свойства** - все свойства DTO должны быть публичными readonly
- **Простая структура** - только данные, без логики

### Презентаторы
- **Преобразование доменных сущностей** - в DTO для Presentation слоя
- **Один презентатор на use case** - для запросных операций
- **Не требуются для команд** - для командных операций презентаторы не используются

## Примеры использования

### Командный Use Case (без возвращаемого значения)
```php
final readonly class DeactivateClientUseCase implements CommandUseCaseInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ClientManagerInterface $clientManager,
    ) {}

    /**
     * Деактивирует клиента, если он существует, и сохраняет изменения.
     */
    public function execute(InputInterface $input): void
    {
        if (!$input instanceof DeactivateClientInput) {
            throw new InvalidArgumentException('Expected DeactivateClientInput.');
        }

        $clientId = new ClientId($input->clientId);
        $client = $this->clientRepository->getById(
            id: $clientId
        );

        if (null === $client) {
            throw new RuntimeException('Client not found');
        }

        $this->clientManager->save(
            client: $client->deactivate()
        );
    }
}
```

### Запросный Use Case (с возвращаемым значением)
```php
final readonly class CreateClientUseCase implements QueryUseCaseInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ClientFactoryInterface $clientFactory,
        private ClientManagerInterface $clientManager,
        private CreateClientPresenterInterface $createClientPresenter,
    ) {}

    /**
     * Создает клиента через фабрику и сохраняет через менеджер.
     * Использование: передать DTO с именем клиента, на выходе получить модель представления.
     */
    public function execute(InputInterface $input): OutputInterface
    {
        /** @var CreateClientInput $createClientInput */
        $createClientInput = $input;

        return $this->createClientPresenter->present(
            client: $this->clientManager->save(
                client: $this->clientFactory->create(
                    id: $this->clientRepository->nextId(),
                    name: $createClientInput->name
                )
            )
        );
    }
}
```

### Использование Input DTO
```php
$input = new CreateClientInput(
    name: 'Test Client'
);

$modelView = $createClientUseCase->execute($input);
```

### Преобразование через презентатор
```php
final readonly class CreateClientPresenter implements CreateClientPresenterInterface
{
    public function present(Client $client): CreateClientModelView
    {
        return new CreateClientModelView(
            id: $client->id->value,
            name: $client->name->value,
            active: $client->active
        );
    }
}
```

## Тестирование

### Unit тесты для Use Cases
```php
final class CreateClientUseCaseTest extends TestCase
{
    private CreateClientUseCase $useCase;
    /** @var ClientRepositoryInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientRepositoryInterface $clientRepository;
    /** @var ClientFactoryInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientFactoryInterface $clientFactory;
    /** @var ClientManagerInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientManagerInterface $clientManager;
    /** @var CreateClientPresenterInterface&\PHPUnit\Framework\MockObject\MockObject */
    private CreateClientPresenterInterface $presenter;

    protected function setUp(): void
    {
        $this->clientRepository = $this->createMock(ClientRepositoryInterface::class);
        $this->clientFactory = $this->createMock(ClientFactoryInterface::class);
        $this->clientManager = $this->createMock(ClientManagerInterface::class);
        $this->presenter = $this->createMock(CreateClientPresenterInterface::class);

        $this->useCase = new CreateClientUseCase(
            $this->clientRepository,
            $this->clientFactory,
            $this->clientManager,
            $this->presenter
        );
    }

    public function testExecuteCreatesClientSuccessfully(): void
    {
        $input = new CreateClientInput(name: 'Test Client');
        $clientIdString = 'client_test-id';
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $modelView = new CreateClientModelView(
            id: 'client_test-id',
            name: 'Test Client',
            active: true
        );

        $this->clientRepository
            ->expects($this->once())
            ->method('nextId')
            ->willReturn($clientIdString)
        ;

        $this->clientFactory
            ->expects($this->once())
            ->method('create')
            ->with('client_test-id', 'Test Client')
            ->willReturn($client)
        ;

        $this->clientManager
            ->expects($this->once())
            ->method('save')
            ->with($client)
            ->willReturn($client)
        ;

        $this->presenter
            ->expects($this->once())
            ->method('present')
            ->with($client)
            ->willReturn($modelView)
        ;

        $result = $this->useCase->execute($input);

        $this->assertSame($modelView, $result);
        $this->assertInstanceOf(CreateClientModelView::class, $result);
    }

    public function testExecuteThrowsExceptionForInvalidInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Expected CreateClientInput.');

        $invalidInput = new class implements InputInterface {};

        $this->useCase->execute($invalidInput);
    }
}
```

### Тестирование командных Use Cases
```php
final class DeactivateClientUseCaseTest extends TestCase
{
    private DeactivateClientUseCase $useCase;
    /** @var ClientRepositoryInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientRepositoryInterface $clientRepository;
    /** @var ClientManagerInterface&\PHPUnit\Framework\MockObject\MockObject */
    private ClientManagerInterface $clientManager;

    protected function setUp(): void
    {
        $this->clientRepository = $this->createMock(ClientRepositoryInterface::class);
        $this->clientManager = $this->createMock(ClientManagerInterface::class);

        $this->useCase = new DeactivateClientUseCase(
            $this->clientRepository,
            $this->clientManager
        );
    }

    public function testExecuteDeactivatesClientSuccessfully(): void
    {
        $input = new DeactivateClientInput(clientId: 'client_test-id');
        $clientId = new ClientId('client_test-id');
        $client = Client::create(id: 'client_test-id', name: 'Test Client');
        $deactivatedClient = $client->deactivate();

        $this->clientRepository
            ->expects($this->once())
            ->method('getById')
            ->with($clientId)
            ->willReturn($client)
        ;

        $this->clientManager
            ->expects($this->once())
            ->method('save')
            ->with($deactivatedClient)
            ->willReturn($deactivatedClient)
        ;

        $this->useCase->execute($input);
    }
}
```

## Преимущества подхода

1. **Чистота архитектуры** - четкое разделение ответственности между слоями
2. **Типобезопасность** - строгая типизация через интерфейсы и DTO
3. **Тестируемость** - легкое мокирование зависимостей через интерфейсы
4. **Поддержка CQRS** - разделение командных и запросных операций
5. **Гибкость** - независимость от инфраструктуры и фреймворков
6. **Простота** - прямолинейная структура use cases и DTO
7. **Современный PHP** - использование readonly классов, строгой типизации и именованных параметров
