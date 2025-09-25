# Инструменты разработки

## Автоматизированные проверки

### bin/run - Единая команда проверки
Выполняет все проверки качества кода последовательно:
```bash
docker compose run --rm ca-app bash bin/run
```

Этапы выполнения:
1. `composer install` (если необходимо)
2. `composer update` - обновление зависимостей
3. `php-cs-fixer` - проверка стиля кода (dry-run)
4. `phpstan` - статический анализ
5. `deptrac` - проверка архитектурных зависимостей
6. `phpunit` - запуск тестов

### Отдельные команды

#### Composer
```bash
# Установка зависимостей
docker compose run --rm ca-app composer install

# Обновление зависимостей
docker compose run --rm ca-app composer update
```

#### PHP-CS-Fixer
```bash
# Проверка стиля кода (без исправления)
docker compose run --rm ca-app bash bin/run cs:check

# Исправление стиля кода
docker compose run --rm ca-app bash bin/run cs:fix

# Прямой вызов
docker compose run --rm ca-app ./vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.dist.php
```

#### PHPStan - Статический анализ
```bash
# Через bin/run
docker compose run --rm ca-app bash bin/run stan

# Прямой вызов
docker compose run --rm ca-app ./vendor/bin/phpstan analyse -c phpstan.neon.dist
```

Уровень анализа: **9** (максимальный)
Подключены правила для Symfony.

#### Deptrac - Контроль архитектурных зависимостей
```bash
# Через bin/run
docker compose run --rm ca-app bash bin/run deptrac

# Прямой вызов
docker compose run --rm ca-app ./vendor/bin/deptrac --config-file=deptrac.yaml
```

Проверяет соблюдение правил Clean Architecture:
- Domain слой не зависит от других слоев
- Application слой зависит только от Domain
- Infrastructure слой может зависеть от Application и Domain
- Presentation слой зависит от Application

#### PHPUnit - Модульное тестирование
```bash
# Через bin/run
docker compose run --rm ca-app bash bin/run phpunit

# Прямой вызов
docker compose run --rm ca-app ./vendor/bin/phpunit

# Через composer
docker compose run --rm ca-app composer test
```

## Docker среда разработки

### Сервисы
- **ca-app** - PHP-FPM 8.4 приложение
- **ca-nginx** - Nginx 1.29 веб-сервер
- **ca-postgres** - PostgreSQL 17 база данных
- **ca-redis** - Redis 8 кэш

### Команды Docker Compose

#### Сборка и запуск
```bash
# Сборка всех контейнеров
docker compose build

# Запуск всех сервисов
docker compose up -d

# Остановка всех сервисов
docker compose down
```

#### Выполнение команд в контейнере
```bash
# Выполнение команды от пользователя user (uid=1000)
docker compose exec -u user ca-app [команда]

# Интерактивная оболочка
docker compose exec -u user ca-app bash

# Одноразовый запуск команды
docker compose run --rm ca-app [команда]
```

### Структура Docker
```
docker/
├── nginx/
│   └── Dockerfile
└── php-fpm/
    └── Dockerfile
```

Каждый сервис имеет свой Dockerfile для кастомизации.

## Настройки инструментов

### PHP-CS-Fixer (.php-cs-fixer.dist.php)
- PSR-12 стандарт кодирования
- Дополнительные правила для Symfony
- Сортировка use-импортов
- Приведение к единому стилю

### PHPStan (phpstan.neon.dist)
- Уровень анализа: 9
- Правила для Symfony
- Проверка типов и null-safety
- Анализ неиспользуемых переменных

### Deptrac (deptrac.yaml)
- Определение слоев архитектуры
- Правила зависимостей между слоями
- Исключения для общих интерфейсов

### PHPUnit (phpunit.xml.dist)
- Автозагрузка классов
- Coverage отчеты
- Тестовые директории: tests/

## Continuous Integration

### Workflow разработки
1. Написание кода
2. Запуск `bin/run` для проверки качества
3. Исправление замечаний
4. Коммит изменений
5. Отправка в репозиторий

### Требования к коду
- Все проверки должны проходить успешно
- Покрытие тестами новой функциональности
- Соблюдение архитектурных принципов
- Документирование изменений
