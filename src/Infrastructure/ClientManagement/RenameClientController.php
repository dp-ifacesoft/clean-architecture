<?php

declare(strict_types=1);

namespace App\Infrastructure\ClientManagement;

use App\Application\ClientManagement\RenameClientRequest;
use App\Application\ClientManagement\RenameClientUseCase;
use App\Presentation\ClientManagement\ClientsView;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Throwable;
use function is_array;
use function is_bool;
use function is_string;

#[Route('/clients/rename', name: 'clients_rename', methods: ['POST'])]
final readonly class RenameClientController
{
    public function __construct(
        private RenameClientUseCase $renameClientUseCase,
        private ClientsView         $clientsView,
    )
    {
    }

    public function __invoke(Request $request, SessionInterface $session): Response
    {
        try {
            $id = (string)$request->request->get('id', '');
            $name = (string)$request->request->get('name', '');

            $this->renameClientUseCase->execute(new RenameClientRequest(clientId: $id, name: $name));

            $recent = $this->getRecentClients($session);
            $content = $this->clientsView->render([
                'updated' => 'Client renamed successfully',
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
