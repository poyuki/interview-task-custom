<?php

declare(strict_types=1);

namespace App\Invoice\Application\Query\Entity;

use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Model\InvoiceProductLine;

class InvoiceProductLineView implements \JsonSerializable
{
    public readonly int $totalPrice;

    public function __construct(
        public readonly string $productName,
        public readonly int $quantity,
        public readonly int $unitPrice,
    ) {
        $this->totalPrice = $unitPrice * $quantity;
    }

    public static function fromInvoiceProductLine(InvoiceProductLine $invoiceProductLine): InvoiceProductLineView
    {
        return new self(
            $invoiceProductLine->getName(),
            $invoiceProductLine->getQuantity(),
            $invoiceProductLine->getPrice(),
        );
    }

    public function jsonSerialize(): array
    {
        return [
            'productName' => $this->productName,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
            'totalPrice' => $this->totalPrice,
        ];
    }
}
