# PHP правила и стандарты

## Версия PHP
Проект использует **PHP 8.4** с новейшими возможностями языка.

## Стиль кодирования

### PSR-12 Extended
Базируется на PSR-12 с дополнительными правилами:
- Строгая типизация: `declare(strict_types=1);`
- Максимальная длина строки: 120 символов
- Отступы: 4 пробела (не табы)
- Кодировка: UTF-8
- Окончания строк: Unix LF

### Классы и свойства
```php
<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement;

// Используем final readonly для неизменяемых классов
final readonly class CreateClientUseCase
{
    // Promoted properties в конструкторе
    public function __construct(
        private ClientFactoryInterface $clientFactory,
        private ClientManagerInterface $clientManager,
    ) {
    }
}

// Богатая доменная модель
final class Client
{
    // Приватный конструктор
    private function __construct(
        private ClientId $id,
        private ClientName $name,
        private bool $isActive = true,
    ) {
    }

    // Статический метод создания
    public static function create(
        ClientId $id,
        ClientName $name,
        ClientRepositoryInterface $clientRepository = null,
        ClientManagerInterface $clientManager = null,
    ): self {
        return new self(id: $id, name: $name);
    }

    // Геттеры для доступа к свойствам
    public function id(): ClientId
    {
        return $this->id;
    }

    public function name(): ClientName
    {
        return $this->name;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    // Бизнес-методы
    public function rename(ClientName $newName): void
    {
        $this->name = $newName;
    }

    public function deactivate(): void
    {
        $this->isActive = false;
    }
}
```

### Интерфейсы
```php
<?php

declare(strict_types=1);

namespace App\Domain\ClientManagement\Interfaces;

use App\Domain\ClientManagement\Client;
use App\Domain\ClientManagement\ClientId;
use App\Domain\Common\Interfaces\RepositoryInterface;

interface ClientRepositoryInterface extends RepositoryInterface
{
    public function findById(ClientId $id): ?Client;
    public function findByName(string $name): ?Client;
    public function findAll(): ClientCollection;
}
```

### Именованные параметры
```php
// Всегда используем именованные параметры
$client = Client::create(
    id: $clientId,
    name: $clientName,
    clientRepository: $this->clientRepository,
    clientManager: $this->clientManager,
);

// В вызовах методов
$this->clientManager->save(
    client: $client,
    flush: true,
);
```

### Типизация
```php
// Строгая типизация везде
public function execute(CreateClientInput $input): void
{
    // ...
}

// Union types для сложных случаев
public function findClient(int|string $identifier): ?Client
{
    // ...
}

// Nullable types
public function getOptionalData(): ?array
{
    return $this->data;
}
```

## Современные возможности PHP 8.4

### Readonly классы
```php
// Для неизменяемых UseCase классов
final readonly class CreateClientUseCase
{
    public function __construct(
        private ClientFactoryInterface $clientFactory,
        private ClientManagerInterface $clientManager,
    ) {
    }
}
```

### Promoted Properties
```php
// Вместо многословного объявления
public function __construct(
    private ClientFactoryInterface $clientFactory,
    private ClientManagerInterface $clientManager,
) {
    // Свойства автоматически объявляются и инициализируются
}
```

### Атрибуты
```php
use Symfony\Component\Routing\Annotation\Route;

#[Route('/clients', name: 'create_client', methods: ['POST'])]
final readonly class CreateClientController
{
    // ...
}
```

### Match выражения
```php
$status = match ($client->status()) {
    ClientStatus::ACTIVE => 'Активен',
    ClientStatus::INACTIVE => 'Неактивен',
    ClientStatus::SUSPENDED => 'Приостановлен',
    default => 'Неизвестно',
};
```

### Null Coalescing
```php
// Использование ?? для значений по умолчанию
$name = $input->name() ?? ClientName::default();

// Присваивание с проверкой на null
$client ??= $this->clientFactory->create(/* ... */);
```

## Принципы написания кода

### KISS - Keep It Simple
```php
// Плохо - избыточная сложность
public function processClient(): void
{
    $client = $this->getClient();
    if ($client !== null) {
        if ($client->isActive()) {
            $this->activateClient($client);
        }
    }
}

// Хорошо - простое решение
public function processClient(): void
{
    $client = $this->getClient();
    if ($client?->isActive()) {
        $this->activateClient($client);
    }
}
```

### Избегание лишних переменных
```php
// Плохо
$clientName = $input->name();
$client = $this->clientFactory->create($clientName);

// Хорошо
$client = $this->clientFactory->create(
    name: $input->name()
);
```

### Цепочки вызовов
```php
// Форматирование длинных цепочек
$result = $this->clientRepository
    ->findByName($name)
    ->filter(fn(Client $client) => $client->isActive())
    ->sort(fn(Client $a, Client $b) => $a->name() <=> $b->name())
    ->toArray();
```

## Обработка ошибок

### Исключения
```php
// Доменные исключения
final class ClientNotFoundException extends DomainException
{
    public static function withId(ClientId $id): self
    {
        return new self(
            message: sprintf('Client with ID %s not found', $id->value())
        );
    }
}

// Использование
public function findById(ClientId $id): Client
{
    return $this->repository->findById($id) 
        ?? throw ClientNotFoundException::withId($id);
}
```

## Документирование

### PHPDoc
```php
/**
 * Создает нового клиента в системе.
 *
 * @param CreateClientInput $input Данные для создания клиента
 * @throws ClientAlreadyExistsException Если клиент уже существует
 */
public function execute(CreateClientInput $input): void
{
    // ...
}
```

### Комментарии в коде
```php
// Объясняем сложную бизнес-логику
if ($client->isActive() && $client->hasActiveProjects()) {
    // Клиента нельзя деактивировать, пока у него есть активные проекты
    throw new ClientDeactivationException(
        'Cannot deactivate client with active projects'
    );
}
```

## Тестирование

### Unit тесты
```php
final class CreateClientUseCaseTest extends TestCase
{
    public function test_creates_client_successfully(): void
    {
        // Arrange
        $input = new CreateClientInput(name: 'Test Client');
        $useCase = new CreateClientUseCase(
            clientFactory: $this->createMock(ClientFactoryInterface::class),
            clientManager: $this->createMock(ClientManagerInterface::class),
        );

        // Act & Assert
        $this->expectNotToPerformAssertions();
        $useCase->execute($input);
    }
}
```

## Качество кода

### Метрики
- Цикломатическая сложность: максимум 10
- Глубина наследования: максимум 5
- Количество параметров метода: максимум 5
- Длина метода: максимум 20 строк

### Статический анализ
- PHPStan уровень 9 (максимальный)
- Проверка типов и null-safety
- Анализ неиспользуемых переменных
- Проверка соответствия интерфейсам
