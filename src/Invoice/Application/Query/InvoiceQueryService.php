<?php

declare(strict_types=1);

namespace App\Invoice\Application\Query;

use App\Invoice\Application\Exception\NotFoundException;
use App\Invoice\Application\Query\Entity\InvoiceView;
use App\Invoice\Domain\Model\Invoice;
use App\Invoice\Domain\Repository\InvoiceRepositoryInterface;

readonly class InvoiceQueryService
{
    public function __construct(
        private InvoiceRepositoryInterface $repository
    ) {
    }

    /**
     * @throws NotFoundException
     */
    public function view(string $id): InvoiceView
    {
        $invoice = $this->repository->findById($id);
        if (!$invoice instanceof Invoice) {
            throw new NotFoundException('Invoice not found.');
        }

        return InvoiceView::fromInvoice($invoice);
    }
}
