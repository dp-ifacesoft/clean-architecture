<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\DeactivateClientRequest;
use App\Application\ClientManagement\DeactivateClientUseCase;
use App\Presentation\ClientManagement\ClientsView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/clients/deactivate', name: 'clients_deactivate', methods: ['POST'])]
final readonly class DeactivateClientController
{
    public function __construct(
        private DeactivateClientUseCase $deactivateClientUseCase,
        private ClientsView             $clientsView,
    )
    {
    }

    public function __invoke(Request $request, SessionInterface $session): Response
    {
        try {
            $id = (string)$request->request->get('id', '');

            $this->deactivateClientUseCase->execute(new DeactivateClientRequest(clientId: $id));

            $recent = $this->getRecentClients($session);
            $content = $this->clientsView->render([
                'updated' => 'Client deactivated successfully',
                'recent' => $recent,
            ]);
        } catch (Throwable $e) {
            $recent = $this->getRecentClients($session);
            $content = $this->clientsView->render([
                'error' => $e->getMessage(),
                'recent' => $recent,
            ]);
        }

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
