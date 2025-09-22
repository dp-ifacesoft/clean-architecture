Слой Application

- Задача: координация сценариев использования (use-cases), оркестрация доменных объектов, транзакционные границы.
- Реализованные use-cases (по контекстам):
  - ClientManagement: CreateClientUseCase, RenameClientUseCase, DeactivateClientUseCase
  - ProjectManagement: CreateProjectUseCase, RenameProjectUseCase, DeactivateProjectUseCase
  - ChangeRequests: CreateChangeRequestUseCase, RenameChangeRequestUseCase, RewriteChangeRequestDescriptionUseCase, DeactivateChangeRequestUseCase
  - TaskTracking (Task): CreateTaskUseCase, RenameTaskUseCase, AssignTaskUseCase
  - TaskTracking (WorkLog): CreateWorkLogUseCase, ChangeWorkLogTimeUseCase, DescribeWorkLogUseCase
