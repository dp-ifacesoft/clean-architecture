Слой Application

Назначение

- Координация сценариев использования (use-cases), оркестрация доменных объектов, определение транзакционных границ.
- Никаких зависимостей на транспорт/фреймворки; только на Domain.

Паттерн Use Case

- Каждый use-case — отдельный сервис с единственным публичным методом execute(Request): void|Response.
- Команда (Command) или Запрос (Query) оформляются как Immutable Request DTO.
- Возвращаемое значение — Response DTO (для Query/комбинированных случаев) или void (для Command), ошибки через
  исключения.

DTO-конвенции

- Request DTO: суффикс Request, только публичные readonly-свойства или приватные с геттерами; валидация входных
  инвариантов в конструкторе.
- Response DTO: суффикс Response, только данные для Presentation-слоя, без доменной логики.
- Названия: CreateTaskRequest, CreateTaskResponse и т.п.

Валидация и ошибки

- Лёгкая синхронная валидация (обязательность полей, форматы) — в Request DTO.
- Бизнес-правила — в домене (сущности/сервисы бросают доменные исключения).
- Маппинг ошибок на HTTP/CLI-коды — ответственность Presentation.

Транзакции и побочные эффекты

- Границы транзакций располагаются на уровне use-case; предполагается Unit of Work/TransactionManager (в демо не
  реализовано).
- Use-case инжектит только интерфейсы репозиториев из Domain; конкретные реализации предоставляются Infrastructure.
- Идемпотентность: для команд с повторным выполнением допускается проверка на существование/версионирование (не
  реализовано в демо).

Реализованные use-cases (по контекстам)

- ClientManagement: CreateClientUseCase, RenameClientUseCase, DeactivateClientUseCase
- ProjectManagement: CreateProjectUseCase, RenameProjectUseCase, DeactivateProjectUseCase
- ChangeRequests: CreateChangeRequestUseCase, RenameChangeRequestUseCase, RewriteChangeRequestDescriptionUseCase,
  DeactivateChangeRequestUseCase
- TaskTracking (Task): CreateTaskUseCase, RenameTaskUseCase, AssignTaskUseCase
- TaskTracking (WorkLog): CreateWorkLogUseCase, ChangeWorkLogTimeUseCase, DescribeWorkLogUseCase

Пример контракта (идея)

- interface UseCase<Request, Response> { public function execute(Request $request): Response; }
- В PHP обобщения отсутствуют: интерфейс не навязываем, следуем соглашению по названию метода execute().
