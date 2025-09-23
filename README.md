Проект: Система учета затраченного времени.

Цель
- Показать подход к проектированию согласно Clean Architecture (Роберт Мартин) и DDD (Крис Эванс) на примере системы учета времени.

Стек и версии
- PHP-FPM 8.4 (образ контейнера собирается из Dockerfile, локально требуется PHP >= 8.4)
- Nginx 1.29
- Postgres 17
- Redis 8
- Presentation-слой реализован на Symfony 7.4

Быстрый старт
- Требования: Docker, Docker Compose
- Запуск всех проверок в контейнере: docker compose run --rm ca-app bash bin/run
- Доступные подкоманды: install, update, cs:check, cs:fix, stan, deptrac, phpunit (см. bin/run или раздел «Инструменты разработки»)
- Пример: docker compose run --rm ca-app bash bin/run cs:check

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

Доменные сущности
- Клиент
- Проект (клиента)
- CR (проекта)
- Исполнитель
- Роль (в конкретном CR)
- Ставка (за роль исполнителя в CR за определенный период)
- Задача (исполнителю назначается роль в CR)
- Запись (данные о проделанной работе по задаче: затраченное время за период/дату)

Навигация по документации
- Гайдлайны проекта: ./.junie/conventions.md
- Инструменты и проверки: ./.junie/tooling.md
- PHP-правила: ./.junie/php.md
- О слоях:
  - src/Domain/README.md — доменная модель и принципы
  - src/Application/README.md — use-cases и DTO
  - src/Infrastructure/README.md — интеграции и хранилища
  - src/Presentation/README.md — интерфейсы и валидация

Инструменты разработки
- Единая команда (в контейнере): docker compose run --rm ca-app bash bin/run
  - Последовательно выполнит: composer install (если нужно), composer update, php-cs-fixer (dry-run), phpstan, deptrac, phpunit
- PHPUnit: ./vendor/bin/phpunit (или composer test)
- PHPStan: ./vendor/bin/phpstan analyse -c phpstan.neon.dist (или composer stan)
- PHP-CS-Fixer: ./vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.dist.php (или composer cs:check)
- Deptrac: ./vendor/bin/deptrac --config-file=deptrac.yaml (или composer deptrac)

Docker (детали)
- Сборка контейнеров: docker compose build
- Приложение (ca-app) собирается из Dockerfile и запускает composer install при старте
- Nginx (ca-nginx) проксирует /app/public (порт 8080), на данный момент HTTP-слой не реализован
- Postgres (ca-postgres) и Redis (ca-redis) поднимаются, но хранилища пока не используются демо-кодом

Реализованный функционал
- Полностью реализована чистая архитектура с 4 слоями (Domain, Application, Infrastructure, Presentation)
- Созданы Use-cases для управления клиентами (создание, переименование, деактивация)
- HTTP контроллеры с Symfony для веб-интерфейса
- InMemory репозитории для демонстрации
- Интеграционные тесты для проверки функционала

Современные возможности PHP 8.4
- Использование readonly классов для неизменяемых объектов (UseCase классы)
- Promoted properties в конструкторах
- Именованные аргументы в вызовах методов
- Строгая типизация и типы Union
- Атрибуты для маршрутизации Symfony
- Приватные свойства с геттерами для инкапсуляции

План развития (возможные шаги)
- Добавить больше Use-cases для ProjectManagement и TaskTracking
- Реализовать персистентные репозитории с Doctrine ORM
- Добавить валидацию входных данных

Стандарты качества
- PSR-12 и сопутствующие правила форматирования (php-cs-fixer)
- Статический анализ уровня 9 (PHPStan), правила Symfony подключены
- Контроль зависимостей слоёв через Deptrac (deptrac.yaml)

Требования к окружению (локально)
- PHP >= 8.4, Composer — если хотите запускать без Docker
- Рекомендуется использовать Docker для повторяемости окружения
