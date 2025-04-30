<?php

declare(strict_types=1);

namespace App\Invoice\Application\Query\Entity;

use App\Invoice\Domain\Model\Invoice;
use JsonSerializable;

class InvoiceView implements JsonSerializable
{
    public function __construct(
        private readonly string $invoiceId,
        private readonly string $invoiceStatus,
        private readonly string $customerName,
        private readonly string $customerEmail,
        private readonly array $invoiceProductLinesViews,
        private readonly int $invoiceTotalPrice
    ) {
    }

    public static function fromInvoice(Invoice $invoice): InvoiceView
    {
        $invoiceProductLineViews = [];
        $totalPrice = 0;
        foreach ($invoice->getInvoiceProductLines() as $invoiceProductLine) {
            $invoiceProductLineView = InvoiceProductLineView::fromInvoiceProductLine($invoiceProductLine);
            $invoiceProductLineViews[] = $invoiceProductLineView;
            $totalPrice += $invoiceProductLineView->totalPrice;
        }

        return new self(
            $invoice->getId()->toString(),
            $invoice->getStatus()->value,
            $invoice->getCustomerName(),
            $invoice->getCustomerEmail(),
            $invoiceProductLineViews,
            $totalPrice

        );
    }

    public function jsonSerialize(): array
    {
        return [
            'invoiceId' => $this->invoiceId,
            'invoiceStatus' => $this->invoiceStatus,
            'customerName' => $this->customerName,
            'customerEmail' => $this->customerEmail,
            'invoiceProductLines' => $this->invoiceProductLinesViews,
            'invoiceTotalPrice' => $this->invoiceTotalPrice,
        ];
    }
}
