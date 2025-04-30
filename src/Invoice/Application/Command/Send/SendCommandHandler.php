<?php

declare(strict_types=1);

namespace App\Invoice\Application\Command\Send;

use App\Invoice\Application\Exception\InvoiceSendingException;
use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Model\InvoiceProductLine;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;
use App\Notification\Domain\Api\NotificationFacadeInterface;
use App\Notification\Domain\Api\TemplateBuilderInterface;
use App\Notification\Domain\Dto\NotificationData;

readonly class SendCommandHandler
{

    public function __construct(
        private InvoiceRepositoryInterface $repository,
        private NotificationFacadeInterface $notificationFacade,
        private TemplateBuilderInterface $templateBuilder,
    ) {
    }

    /**
     * @throws NotFoundException
     * @throws InvoiceSendingException
     */
    public function __invoke(SendCommand $sendCommand): void
    {
        $invoice = $this->repository->findById($sendCommand->id);
        if (null === $invoice) {
            if (!$invoice instanceof Invoice) {
                throw new NotFoundException('Invoice not found.');
            }
        }
        if (!$invoice->isNotifiable()) {
            throw new InvoiceSendingException(
                sprintf(
                    'Impossible to send invoice `%s`, status must be `draft` or all invoice product lines price and quantity must be greater the 0',
                    $invoice->getId()
                )
            );
        }
        $notificationData = new NotificationData(
            $invoice->getId(),
            $invoice->getCustomerEmail(),
            subject: sprintf('Invoice #%s', $invoice->getId()),
            message: $this->templateBuilder->build('invoice', [
                'customerName' => $invoice->getCustomerName(),
                'productLines' => $invoice->getInvoiceProductLines()->map(
                    fn(InvoiceProductLine $invoiceProductLine) => [
                        'name' => $invoiceProductLine->getName(),
                        'price' => $invoiceProductLine->getPrice(),
                        'quantity' => $invoiceProductLine->getQuantity(),
                    ]
                )->toArray()
            ]),
        );

        $this->notificationFacade->notify($notificationData);
        $invoice->notify();
        $this->repository->save($invoice);
    }
}
