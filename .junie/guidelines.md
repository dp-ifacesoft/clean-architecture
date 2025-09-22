Проект должен придерживаться основных парадигм и подходов, в частности
- чистой архитектуре (clean architecture) Роберта Мартина
- Предметно-ориентированный дизайн (DDD) Криса Эванса
- Следовать принципам SOLID (Single Responsibility Principle, Open/Closed Principle, Liskov Substitution Principle, Interface Segregation Principle, Dependency Inversion Principle)
- Следовать принципу KISS (Keep It Simple, Stupid/Simple — «Делай проще»)
- Программный код (/src) должен верхнеуровнево разбит на слои Domain, Application, Infrastructure, Presentation. Каждый слой будет (если требуется) содержать директории с названием ограниченного контекста. Директория с ограниченным контекстом содержит плоский список файлов-классов (Тип и назначение будут фигурировать в имени класса), за исключением директорий Interfaces (для интерфейсов соотвествующего ограниченного контекста) и Abstracts (для абстрактных классов ограниченного контекста)

Докеризация проекта:
- php-fpm 8 
- nginx 1.29 
- Postgres 17 
- redis 8

На Presentation слое используем следующие технологии и фреймворке:
- Symfony 7.4
- Postgres 17
- Redis 8

Обязательные проверки (должны быть учтены в скрипте bin/run):
- composer update
- php-cs-fixer
- phpstan
- deptrac
- phpunit

Обязательные проверки через запуск docker compose run ca-app bash bin/run до выполнения задания и по его окончания
