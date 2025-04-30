<?php

declare(strict_types=1);

namespace App\Notification\Infrastructure\Http\Controller;

use App\Notification\Application\Service\NotificationService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class HookAction
{
    public function __construct(private readonly NotificationService $notificationService)
    {
    }

    public function __invoke(string $action, string $reference): Response
    {
        match ($action) {
            'delivered' => $this->notificationService->delivered($reference),
            default => throw new badRequestHttpException('not supported action'),
        };
        return new Response();
    }
}
