<?php

declare(strict_types=1);

namespace App\Infrastructure\Common;

use App\Application\Common\Interfaces\OutputInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ViewEvent;

/**
 * Слушатель kernel.view для преобразования результата контроллера (ModelView)
 * в HTTP-ответ. Как использовать: вернуть из контроллера объект, реализующий
 * OutputInterface (модель представления), а слушатель сформирует Response.
 */
#[AsEventListener(event: 'kernel.view', method: '__invoke')]
final readonly class ModelViewListener
{
    /**
     * Преобразует объект ModelView (OutputInterface) в JSON-ответ.
     * Использование: автоматически вызывается фреймворком на событии kernel.view.
     */
    public function __invoke(ViewEvent $event): void
    {
        $result = $event->getControllerResult();
        if (!$result instanceof OutputInterface) {
            return; // ничего не делаем для чужих типов
        }

        // Простейшая сериализация публичных свойств в JSON согласно принципу KISS.
        // Для реального UI этот слой может делегировать в Presentation View.
        $data = get_object_vars($result);
        $event->setResponse(new JsonResponse(data: $data, status: Response::HTTP_OK));
    }
}
