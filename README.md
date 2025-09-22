Демонстрационный проект: Система учета затраченного времени подход к проектированию согласно Clean Architecture (Роберт Мартин) и DDD (Крис Эванс), соблюдаем принципы программирования SOLID, KISS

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

Замечания по модели
- Агрегаты изолированы и ссылаются друг на друга по идентификаторам (строки), а не прямыми ссылками — во избежание циклических зависимостей между контекстами и для облегчения тестирования.
- Инварианты проверяются в конструкторах/сеттер-подобных методах (валидация пустых значений, положительных чисел и т.п.).
- Rate определен на период DateRange и включает размер ставки в минимальных денежных единицах (amountCentsPerHour) и валюту.

Дальшие шаги (возможные)
- Реализовать Application use-cases (создание клиента/проекта/CR, назначение роли и ставки, создание задачи, создание записи о времени).
- Добавить реализации репозиториев в Infrastructure (например, InMemory и/или PDO/ORM варианты).
- Сформировать адаптеры для Presentation (HTTP контроллеры/CLI команды) и простые сценарии запуска.

Версия PHP
- Код переведён на PHP 8.4 (используются строгие типы, readonly-классы для value-объектов, promotion + readonly для идентификаторов агрегатов, типизированные свойства/возвраты, DateTimeImmutable и т.д.).

Инструменты разработки
- PHPUnit: модульные тесты для доменных сущностей (tests/*), конфиг phpunit.xml.dist
- PHPStan: статический анализ, конфиг phpstan.neon.dist
- PHP-CS-Fixer: стиль кода согласно PSR-12 и миграциям PHP 8.0/8.1 (.php-cs-fixer.dist.php)
- Deptrac: контроль зависимостей между слоями Clean Architecture (deptrac.yaml)

Docker
- Требования: Docker, Docker Compose
- Сборка контейнера: docker compose build
- Установка зависимостей (в контейнере): docker compose run --rm app composer install
- Запуск тестов: docker compose run --rm app ./vendor/bin/phpunit
- Запуск статического анализа: docker compose run --rm app ./vendor/bin/phpstan analyse -c phpstan.neon.dist
- Проверка стиля кода: docker compose run --rm app ./vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.dist.php
- Автоисправление стиля: docker compose run --rm app ./vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.dist.php
- Проверка слоев Deptrac: docker compose run --rm app ./vendor/bin/deptrac --config-file=deptrac.yaml

Composer-скрипты (локально или в контейнере)
- Тесты: composer test
- Статический анализ: composer stan
- Фиксация стиля: composer cs:fix
- Проверка стиля: composer cs:check
- Проверка зависимостей слоев: composer deptrac


Обязательные проверки
- Согласно .junie/guidelines.md, перед началом работы и после её завершения необходимо запускать все проверки в контейнере одной командой:

  docker compose run --rm app bash bin/run

- Скрипт bin/run выполняет последовательно:
  - composer update (с запасом на повторные попытки)
  - php-cs-fixer (auto-fix)
  - phpstan
  - deptrac
  - phpunit
