<?php

declare(strict_types=1);

namespace App\Infrastructure\ProjectManagement;

use App\Presentation\ProjectManagement\ProjectsView;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/projects', name: 'projects_index', methods: ['GET'])]
final readonly class ProjectsIndexController
{
    public function __construct(
        private ProjectsView $projectsView,
    )
    {
    }

    public function __invoke(SessionInterface $session): Response
    {
        $recent = $this->getRecentProjects($session);
        $content = $this->projectsView->render(['recent' => $recent]);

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
