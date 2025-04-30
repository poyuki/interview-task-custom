<?php

declare(strict_types=1);

namespace App\Invoice\Infrastructure\Http\Controller;

use App\Invoice\Application\Command\Send\SendCommand;
use App\Invoice\Application\Command\Send\SendCommandHandler;
use App\Invoice\Application\Exception\InvoiceSendingException;
use App\Invoice\Application\Exception\NotFoundException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

final class SendAction
{

    public function __construct(private readonly SendCommandHandler $commandHandler)
    {
    }

    public function __invoke(string $id): Response
    {
        try {
            ($this->commandHandler)(new SendCommand($id));
            return new Response(status: 200);
        } catch (NotFoundException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e);
        } catch (InvoiceSendingException $e) {
            throw new BadRequestHttpException($e->getMessage(), $e);
        }
    }
}
