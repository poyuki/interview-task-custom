<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Delivered;

use App\Invoice\Application\Exception\InvoiceDeliveryException;
use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;

readonly class DeliveredCommandHandler
{
    public function __construct(private InvoiceRepositoryInterface $repository)
    {
    }

    /**
     * @throws NotFoundException
     * @throws InvoiceDeliveryException
     */
    public function __invoke(DeliveredCommand $command): void
    {
        $invoice = $this->repository->findById($command->referenceId);

        if (null === $invoice) {
            if (!$invoice instanceof Invoice) {
                throw new NotFoundException('Invoice not found.');
            }
        }
        if (!$invoice->isDeliverable()) {
            throw new InvoiceDeliveryException(
                sprintf(
                    'Invoice `%s` is not deliverable. Status is %s',
                    $invoice->getId(),
                    $invoice->getStatus()->value
                )
            );
        }
        $invoice->deliver();
        $this->repository->save($invoice);
    }

}
