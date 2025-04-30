<?php

declare(strict_types=1);

namespace App\Invoice\Domain\Factory;

use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Model\InvoiceProductLine;

class InvoiceFactory
{
    public function create(string $customerName, string $customerEmail, $productLines = []): Invoice
    {
        $invoice = new Invoice($customerName, $customerEmail);
        foreach ($productLines as $productLine) {
            $invoice->addProductLineToInvoice(
                new InvoiceProductLine(
                    $productLine['name'],
                    $productLine['quantity'],
                    $productLine['price'],
                    $invoice,
                )
            );
        }
        return $invoice;
    }
}
