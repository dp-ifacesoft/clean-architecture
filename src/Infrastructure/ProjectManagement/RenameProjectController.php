<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Application\ProjectManagement\RenameProjectRequest;
use App\Application\ProjectManagement\RenameProjectUseCase;
use App\Presentation\ProjectManagement\ProjectsView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/projects/rename', name: 'projects_rename', methods: ['POST'])]
final readonly class RenameProjectController
{
    public function __construct(
        private RenameProjectUseCase $renameProjectUseCase,
        private ProjectsView         $projectsView,
    )
    {
    }

    public function __invoke(Request $request, SessionInterface $session): Response
    {
        try {
            $id = (string)$request->request->get('id', '');
            $name = (string)$request->request->get('name', '');

            $this->renameProjectUseCase->execute(new RenameProjectRequest(projectId: $id, name: $name));

            $recent = $this->getRecentProjects($session);
            $content = $this->projectsView->render([
                'updated' => 'Project renamed successfully',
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
        if (!is_array($recent)) {
            return [];
        }

        return array_values(array_filter($recent, static function ($item): bool {
            return is_array($item)
                && isset($item['id'], $item['clientId'], $item['name'], $item['active'])
                && is_string($item['id'])
                && is_string($item['clientId'])
                && is_string($item['name'])
                && is_bool($item['active']);
        }));
    }
}
