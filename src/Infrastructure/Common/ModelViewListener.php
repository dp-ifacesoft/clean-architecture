<?php

declare(strict_types=1);

namespace App\Infrastructure\Common;

use App\Application\Billing\CreateRateModelView;
use App\Application\Billing\ListRatesModelView;
use App\Application\ChangeRequests\ChangeRequestModelView;
use App\Application\ChangeRequests\ListChangeRequestsModelView;
use App\Application\ClientManagement\CreateClientModelView;
use App\Application\ClientManagement\ListClientsModelView;
use App\Application\IdentityAccess\CreatePerformerModelView;
use App\Application\IdentityAccess\ListPerformersModelView;
use App\Application\ProjectManagement\ListProjectsModelView;
use App\Application\ProjectManagement\ProjectModelView;
use App\Application\TaskTracking\ListTasksModelView;
use App\Application\TaskTracking\ListWorkLogsModelView;
use App\Application\TaskTracking\TaskModelView;
use App\Application\TaskTracking\WorkLogModelView;
use App\Infrastructure\Billing\Interfaces\RatesViewInterface;
use App\Infrastructure\ChangeRequests\Interfaces\ChangeRequestsViewInterface;
use App\Infrastructure\ClientManagement\Interfaces\ClientsViewInterface;
use App\Infrastructure\IdentityAccess\Interfaces\PerformersViewInterface;
use App\Infrastructure\ProjectManagement\Interfaces\ProjectsViewInterface;
use App\Infrastructure\TaskTracking\Interfaces\TasksViewInterface;
use App\Infrastructure\TaskTracking\Interfaces\WorkLogsViewInterface;
use App\Presentation\Common\LayoutView;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ViewEvent;

/**
 * Обработчик события kernel.view для преобразования ModelView в HTML ответ.
 * Как использовать: автоматически вызывается Symfony при возврате ModelView из контроллера.
 */
final readonly class ModelViewListener
{
    public function __construct(
        private ClientsViewInterface $clientsView,
        private ProjectsViewInterface $projectsView,
        private ChangeRequestsViewInterface $changeRequestsView,
        private PerformersViewInterface $performersView,
        private RatesViewInterface $ratesView,
        private TasksViewInterface $tasksView,
        private WorkLogsViewInterface $workLogsView,
        private LayoutView $layoutView
    ) {}

    /**
     * Обрабатывает событие kernel.view и преобразует ModelView в HTML ответ.
     * Как использовать: автоматически вызывается Symfony при возврате ModelView из контроллера.
     *
     * @param ViewEvent $event Событие представления Symfony
     */
    public function __invoke(ViewEvent $event): void
    {
        $controllerResult = $event->getControllerResult();

        if (!$this->isModelView($controllerResult)) {
            return;
        }

        $content = $this->renderModelView($controllerResult);
        $title = $this->getTitleForModelView($controllerResult);
        $html = $this->layoutView->render((object) ['name' => $title, 'content' => $content]);

        $event->setResponse(new Response($html));
    }

    /**
     * Проверяет, является ли объект ModelView.
     * Как использовать: внутренний метод для определения типа объекта.
     *
     * @param mixed $object Объект для проверки
     *
     * @return bool True если объект является ModelView
     */
    private function isModelView(mixed $object): bool
    {
        return $object instanceof CreateClientModelView
            || $object instanceof ListClientsModelView
            || $object instanceof ProjectModelView
            || $object instanceof ListProjectsModelView
            || $object instanceof ChangeRequestModelView
            || $object instanceof ListChangeRequestsModelView
            || $object instanceof CreatePerformerModelView
            || $object instanceof ListPerformersModelView
            || $object instanceof CreateRateModelView
            || $object instanceof ListRatesModelView
            || $object instanceof TaskModelView
            || $object instanceof ListTasksModelView
            || $object instanceof WorkLogModelView
            || $object instanceof ListWorkLogsModelView;
    }

    /**
     * Рендерит ModelView в HTML контент.
     * Как использовать: внутренний метод для выбора правильного View.
     *
     * @param mixed $modelView Объект ModelView для рендеринга
     *
     * @return string HTML контент
     */
    private function renderModelView(mixed $modelView): string
    {
        return match (true) {
            $modelView instanceof CreateClientModelView,
            $modelView instanceof ListClientsModelView => $this->clientsView->render($modelView),

            $modelView instanceof ProjectModelView,
            $modelView instanceof ListProjectsModelView => $this->projectsView->render($modelView),

            $modelView instanceof ChangeRequestModelView,
            $modelView instanceof ListChangeRequestsModelView => $this->changeRequestsView->render($modelView),

            $modelView instanceof CreatePerformerModelView,
            $modelView instanceof ListPerformersModelView => $this->performersView->render($modelView),

            $modelView instanceof CreateRateModelView,
            $modelView instanceof ListRatesModelView => $this->ratesView->render($modelView),

            $modelView instanceof TaskModelView,
            $modelView instanceof ListTasksModelView => $this->tasksView->render($modelView),

            $modelView instanceof WorkLogModelView,
            $modelView instanceof ListWorkLogsModelView => $this->workLogsView->render($modelView),

            default => throw new RuntimeException(\sprintf('Unsupported ModelView type: %s', \is_object($modelView) ? $modelView::class : \gettype($modelView)))
        };
    }

    /**
     * Получает заголовок страницы для ModelView.
     * Как использовать: внутренний метод для определения заголовка страницы.
     *
     * @param mixed $modelView Объект ModelView
     *
     * @return string Заголовок страницы
     */
    private function getTitleForModelView(mixed $modelView): string
    {
        return match (true) {
            $modelView instanceof CreateClientModelView,
            $modelView instanceof ListClientsModelView => 'Клиенты',

            $modelView instanceof ProjectModelView,
            $modelView instanceof ListProjectsModelView => 'Проекты',

            $modelView instanceof ChangeRequestModelView,
            $modelView instanceof ListChangeRequestsModelView => 'Запросы на изменения',

            $modelView instanceof CreatePerformerModelView,
            $modelView instanceof ListPerformersModelView => 'Исполнители',

            $modelView instanceof CreateRateModelView,
            $modelView instanceof ListRatesModelView => 'Ставки',

            $modelView instanceof TaskModelView,
            $modelView instanceof ListTasksModelView => 'Задачи',

            $modelView instanceof WorkLogModelView,
            $modelView instanceof ListWorkLogsModelView => 'Учет времени',

            default => 'Clean Architecture'
        };
    }
}
