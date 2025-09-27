<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\ClientModelView;
use App\Application\ClientManagement\CreateClientRequest;
use App\Application\ClientManagement\CreateClientUseCase;
use App\Presentation\ClientManagement\ClientsView;
use RuntimeException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;
use function array_slice;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/clients/create', name: 'clients_create', methods: ['POST'])]
final readonly class CreateClientController
{
    public function __construct(
        private CreateClientUseCase $createClientUseCase,
        private ClientsView         $clientsView,
    )
    {
    }

    public function __invoke(Request $request, SessionInterface $session): Response
    {
        try {
            $name = (string)$request->request->get('name', '');
            $clientModelView = $this->createClientUseCase->execute(new CreateClientRequest(name: $name));
            if (!$clientModelView instanceof ClientModelView) {
                throw new RuntimeException('Unexpected model view type returned');
            }

            $row = [
                'id' => $clientModelView->id,
                'name' => $clientModelView->name,
                'active' => $clientModelView->active,
            ];

            // Update recent clients
            $recent = $this->getRecentClients($session);
            array_unshift($recent, $row);
            $recent = array_slice($recent, 0, 10);
            $session->set('recent.clients', $recent);

            $content = $this->clientsView->render([
                'created' => $row,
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
