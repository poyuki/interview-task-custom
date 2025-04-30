<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\Http\Controller;

use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Application\Query\InvoiceQueryService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final readonly class ViewAction
{
    public function __construct(private InvoiceQueryService $queryService)
    {
    }

    public function __invoke(string $id): JsonResponse
    {
        try {
            return new JsonResponse($this->queryService->view($id));
        } catch (NotFoundException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e);
        }
    }
}
