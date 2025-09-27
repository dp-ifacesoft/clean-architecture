Слой Domain

Назначение

- Чистая предметная модель (Entities, Value Objects, Domain Services) и контракты (интерфейсы) репозиториев.
- Полная независимость от инфраструктуры, фреймворков и транспорта.
- Следование принципам DDD с богатыми доменными моделями и инкапсуляцией бизнес-логики.

Ограниченные контексты

- ClientManagement — управление клиентами (Entity: Client; Repository: ClientRepositoryInterface; Сервисы:
  ClientFactoryInterface, ClientManagerInterface).
- ProjectManagement — проекты клиентов (Entity: ProjectEntity; Repository: ProjectRepositoryInterface; Сервисы:
  ProjectFactoryInterface, ProjectManagerInterface).
- ChangeRequests — изменения в проекте (Entity: ChangeRequestEntity; Repository: ChangeRequestRepositoryInterface;
  Сервисы: ChangeRequestFactoryInterface, ChangeRequestManagerInterface).
- IdentityAccess — исполнители и роли (Entities: PerformerEntity, RoleEntity, RoleAssignmentEntity; Repositories:
  PerformerRepositoryInterface, RoleRepositoryInterface, RoleAssignmentRepositoryInterface; Сервисы:
  PerformerFactoryInterface, PerformerManagerInterface, RoleFactoryInterface, RoleManagerInterface,
  RoleAssignmentFactoryInterface, RoleAssignmentManagerInterface).
- Billing — ставки для ролей (Entity: RateEntity; Repository: RateRepositoryInterface; Сервисы: RateFactoryInterface,
  RateManagerInterface; Общие VO: DateRange).
- TaskTracking — задачи и записи времени (Entities: TaskEntity, WorkLogEntity; Repositories: TaskRepositoryInterface,
  WorkLogRepositoryInterface; Сервисы: TaskFactoryInterface, TaskManagerInterface, WorkLogFactoryInterface,
  WorkLogManagerInterface).

Архитектурные принципы

- Entities инкапсулируют инварианты и бизнес-правила, изменяют состояние через методы.
- Value Objects иммутабельны, сравнение по значению.
- Domain Services содержат доменную логику, не подходящую сущностям/VO.
- Отсутствуют зависимости на I/O и сторонние библиотеки.
- События домена в демо не используются, но возможны через базовый AggregateRoot.

Правила кодирования

- В каждом PHP-файле — declare(strict_types=1).
- Явные типы аргументов и возвращаемых значений.
- Исключения домена описывают нарушение инвариантов и бизнес-ошибки; сообщения — предметные, без технических деталей.

Репозитории (контракты)

- Интерфейсы расположены в соответствующих контекстах Domain.
- Методы договоров не протекают инфраструктурными деталями (никаких ORM-типов, только доменные
  типы/идентификаторы/коллекции).
- Возврат nullable/Option при отсутствии сущности; массовые выборки — коллекции/итераторы.

Инварианты и примеры

- Client/Project/ChangeRequest могут быть деактивированы — состояние хранится в сущности, а команды на изменение
  проверяют допустимость.
- WorkLog хранит время работы за день/период; изменять можно только временем и описанием согласно политикам.
