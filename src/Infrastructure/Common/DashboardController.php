<?php

declare(strict_types=1);

namespace App\Infrastructure\Common;

use App\Presentation\Common\LayoutView;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/', name: 'home', methods: ['GET'])]
final readonly class DashboardController
{
    public function __construct(
        private LayoutView $layoutView,
    )
    {
    }

    public function __invoke(): Response
    {
        $content = '<p>Welcome. Use the navigation to manage entities (Clients, Projects). This is a simple server-side HTML demo.</p>';

        $html = $this->layoutView->render([
            'title' => 'Home',
            'content' => $content,
        ]);

        return new Response($html);
    }
}
