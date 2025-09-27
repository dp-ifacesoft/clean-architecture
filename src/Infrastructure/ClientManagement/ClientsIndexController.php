<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Presentation\ClientManagement\ClientsView;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/clients', name: 'clients_index', methods: ['GET'])]
final readonly class ClientsIndexController
{
    public function __construct(
        private ClientsView $clientsView,
    )
    {
    }

    public function __invoke(SessionInterface $session): Response
    {
        $recent = $this->getRecentClients($session);
        $content = $this->clientsView->render(['recent' => $recent]);

        return new Response($content);
    }

    /**
     * @return list<array{id: string, name: string, active: bool}>
     */
    private function getRecentClients(SessionInterface $session): array
    {
        $recent = $session->get('recent.clients', []);
        if (!is_array($recent)) {
            return [];
        }

        return array_values(array_filter($recent, static function ($item): bool {
            return is_array($item)
                && isset($item['id'], $item['name'], $item['active'])
                && is_string($item['id'])
                && is_string($item['name'])
                && is_bool($item['active']);
        }));
    }
}
