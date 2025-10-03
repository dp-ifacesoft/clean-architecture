<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\CreateProjectInput;
use App\Application\ProjectManagement\CreateProjectUseCase;
use App\Application\ProjectManagement\ProjectModelView;
use App\Presentation\ProjectManagement\ProjectsView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;

#[Route('/projects/create', name: 'projects_create', methods: ['POST'])]
final readonly class CreateProjectController
{
    public function __construct(
        private CreateProjectUseCase $createProjectUseCase,
        private ProjectsView $projectsView,
    ) {}

    public function __invoke(Request $request, SessionInterface $session): Response
    {
        try {
            $clientId = (string) $request->request->get('clientId', '');
            $name = (string) $request->request->get('name', '');

            /** @var ProjectModelView $projectModelView */
            $projectModelView = $this->createProjectUseCase->execute(
                new CreateProjectInput(clientId: $clientId, name: $name)
            );

            $row = [
                'id' => $projectModelView->id,
                'clientId' => $projectModelView->clientId,
                'name' => $projectModelView->name,
                'active' => $projectModelView->active,
            ];

            // Update recent projects
            $recent = $this->getRecentProjects($session);
            array_unshift($recent, $row);
            $recent = \array_slice($recent, 0, 10);
            $session->set('recent.projects', $recent);

            $content = $this->projectsView->render([
                'created' => $row,
                'recent' => $recent,
            ]);
        } catch (Throwable $e) {
            $recent = $this->getRecentProjects($session);
            $content = $this->projectsView->render([
                'error' => $e->getMessage(),
                'recent' => $recent,
            ]);
        }

        return new Response($content);
    }

    /**
     * @return list<array{id: string, clientId: string, name: string, active: bool}>
     */
    private function getRecentProjects(SessionInterface $session): array
    {
        $recent = $session->get('recent.projects', []);
        if (!\is_array($recent)) {
            return [];
        }

        return array_values(array_filter($recent, static function ($item): bool {
            return \is_array($item)
                && isset($item['id'], $item['clientId'], $item['name'], $item['active'])
                && \is_string($item['id'])
                && \is_string($item['clientId'])
                && \is_string($item['name'])
                && \is_bool($item['active']);
        }));
    }
}
