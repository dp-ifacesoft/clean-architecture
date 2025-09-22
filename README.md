Проект: Система учета затраченного времени.

Цель
- Показать подход к проектированию согласно Clean Architecture (Роберт Мартин) и DDD (Крис Эванс) на примере системы учета времени.

Структура слоев (src)
- Domain — доменная модель, агрегаты, value-объекты, интерфейсы репозиториев. Не зависит от других слоев.
- Application — сценарии использования (use-cases), оркестрация доменных объектов. Зависит только от Domain.
- Infrastructure — реализации интерфейсов, доступ к БД/файлам/сетям и пр. Зависит от Application/Domain.
- Presentation — слой взаимодействия (HTTP/CLI/UI), DTO, валидации. Зависит от Application.

Ограниченные контексты (Bounded Contexts) в доменном слое
- ClientManagement — управление клиентами.
  - Entities: Client
  - Interfaces: ClientRepositoryInterface
- ProjectManagement — проекты клиентов.
  - Entities: Project
  - Interfaces: ProjectRepositoryInterface
- ChangeRequests — изменения/CR в рамках проекта.
  - Entities: ChangeRequest
  - Interfaces: ChangeRequestRepositoryInterface
- IdentityAccess — исполнители и их роли в контексте CR.
  - Entities: Performer, Role, RoleAssignment
  - Interfaces: PerformerRepositoryInterface, RoleRepositoryInterface, RoleAssignmentRepositoryInterface
- Billing — ставки (за роль исполнителя в CR) на период.
  - Entities: Rate
  - Interfaces: RateRepositoryInterface
  - Value Objects (общие): DateRange
- TaskTracking — задачи и записи (work logs) по выполненной работе.
  - Entities: Task, WorkLog
  - Interfaces: TaskRepositoryInterface, WorkLogRepositoryInterface

Доменные сущности:
- Клиент, 
- Проект (клиента), 
- CR (проекта), 
- Исполнитель, 
- Роль (в конкретном CR), 
- Ставка (за роль исполнителя в CR за определенный период), 
- Задача (исполнителю назначается роль в CR), 
- Запись (Это данные по проделанной работе по задаче - время затраченное за период времени (на конкретную дату)).


Дальшие шаги (возможные)
- Реализовать Application use-cases (создание клиента/проекта/CR, назначение роли и ставки, создание задачи, создание записи о времени).
- Добавить реализации репозиториев в Infrastructure (например, InMemory и/или PDO/ORM варианты).
- Сформировать адаптеры для Presentation (HTTP контроллеры/CLI команды) и простые сценарии запуска.

Инструменты разработки
- PHPUnit: модульные тесты для доменных сущностей (tests/*), конфиг phpunit.xml.dist
- PHPStan: статический анализ, конфиг phpstan.neon.dist
- PHP-CS-Fixer: стиль кода согласно PSR-12 и др (.php-cs-fixer.dist.php)
- Deptrac: контроль зависимостей между слоями Clean Architecture (deptrac.yaml)

Docker
- Требования: Docker, Docker Compose
- Сборка контейнера: docker compose build
- Установка зависимостей (в контейнере): docker compose run ca-app composer install
- Запуск тестов: docker compose run ca-app ./vendor/bin/phpunit
- Запуск статического анализа: docker compose run ca-app ./vendor/bin/phpstan analyse -c phpstan.neon.dist
- Проверка стиля кода: docker compose run ca-app ./vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.dist.php
- Автоисправление стиля: docker compose run ca-app ./vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.dist.php
- Проверка слоев Deptrac: docker compose run ca-app ./vendor/bin/deptrac --config-file=deptrac.yaml

Composer-скрипты (локально или в контейнере)
- Тесты: composer test
- Статический анализ: composer stan
- Фиксация стиля: composer cs:fix
- Проверка стиля: composer cs:check
- Проверка зависимостей слоев: composer deptrac
