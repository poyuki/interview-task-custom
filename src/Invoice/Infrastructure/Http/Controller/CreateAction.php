<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\Http\Controller;

use App\Invoice\Application\Command\Create\CreateCommand;
use App\Invoice\Application\Command\Create\CreateCommandHandler;
use App\Invoice\Infrastructure\Http\Request\CreateInvoiceRequest;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CreateAction
{
    public function __construct(
        private readonly CreateCommandHandler $createCommandHandler,
        private readonly ValidatorInterface $validator
    ) {
    }

    public function __invoke(Request $request): Response
    {
        $createInvoiceRequest = CreateInvoiceRequest::fromRequest($request);

        $errors = $this->validator->validate($createInvoiceRequest);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }

            return new JsonResponse($errorMessages, 400);
        }
        $createCommand = new CreateCommand(
            $createInvoiceRequest->customerName,
            $createInvoiceRequest->customerEmail,
            array_map(fn($invoiceProductLine) => $invoiceProductLine->toArray(), $createInvoiceRequest->productLines)
        );
        $id = ($this->createCommandHandler)($createCommand);
        return new Response($id, status: 201);
    }
}
